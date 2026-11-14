<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Account;

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Controller;
use App\Managers\AccountManager;
use App\Managers\ShopManager;
use App\Models\Core\Address;
use App\Models\Core\Courier;
use App\Models\Core\Order;
use App\Models\Core\Setting;
use App\Models\ETC\Country;
use App\Models\ETC\Currency;
use App\Models\ETC\Region;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function showOrderHistory(Request $request)
    {
        /**
         * @var \App\Models\Auth\User $user
         */
        $user = $request->user();
        return view('customer.account.order-history', [
            'orders' => $user->orders()->orderByDesc('created_at')->paginate(4),
        ]);
    }

    public function showDetails(Request $request, Order $order)
    {
        abort_unless($order->user->is($request->user()), 404);

        return view('customer.account.order-details', ['order' => $order]);
    }

    public function showPaymentForm(Request $request, Order $order)
    {
        abort_unless($order->user->is($request->user()), 404);
        abort_unless($order->status == Order::S_UNPAID, redirect()->route('account.order-details', ['order' => $order]));

        $defaultCurrency     = Currency::getDefault();
        $paystack_enabled    = Setting::get(Setting::KEY_ENABLE_PAYSTACK);
        $paystack_public_key = Setting::get(Setting::KEY_PAYSTACK_PUBLIC);

        return view('customer.account.order-payment', [
            'order'               => $order,
            'defaultCurrency'     => $defaultCurrency,
            'paystack_enabled'    => $paystack_enabled,
            'paystack_public_key' => $paystack_public_key,
        ]);
    }

    public function verifyPayment(Request $request, Order $order, $processor): RedirectResponse
    {
        abort_unless($order->user->is($request->user()), 404);

        if ($order->status == Order::S_UNPAID) {
            switch ($processor) {
                case 'paystack':
                {
                    $paystack_secret_key = Setting::get(Setting::KEY_PAYSTACK_SECRET);

                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL            => "https://api.paystack.co/transaction/verify/$order->uuid",
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING       => "",
                        CURLOPT_MAXREDIRS      => 10,
                        CURLOPT_TIMEOUT        => 30,
                        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST  => "GET",
                        CURLOPT_HTTPHEADER     => [
                            "Authorization: Bearer $paystack_secret_key",
                            "Cache-Control: no-cache",
                        ],
                    ]);

                    $response = json_decode(curl_exec($curl), true);
                    $err      = curl_error($curl);
                    curl_close($curl);

                    if (!$err) {
                        $DC = Currency::getDefault();
                        if (
                            $response['status'] and $response['data']['status'] == 'success' and
                            $response['data']['currency'] == $DC->alpha_code and $response['data']['amount'] >= $order->net_total
                        ) {
                            $order->update([
                                'status'          => Order::S_PAYMENT_OK,
                                'paid_at'         => Carbon::createFromTimeString($response['data']['paid_at'])->toString(),
                                'payment_details' => $response['data']['authorization']
                            ]);

                            //ToDo: send email/sms to business owner

                            return redirect()->route('account.order-details', ['order' => $order]);
                        }
                    }
                    break;
                }
                case 'flutterwave':
                {
                    break;
                }
            }

            $request->session()->flash('error_message', 'Sorry! We could not verify your payment at the moment.');

            return redirect()->route('account.make-payment', ['order' => $order]);
        }

        return redirect()->route('account.order-details', ['order' => $order]);
    }

    public function placeOrder(Request $request): array
    {
        DB::beginTransaction();
        $input = self::validateRequest($request, true);

        $user         = $request->user();
        $shoppingCart = ShopManager::getCart($request);
        ShopManager::updateCart($shoppingCart, $input['products']);

        if (!is_object($user)) {
            $request->validate([
                'billing.email' => 'unique:auth_users,email',
            ], [
                'billing.email.unique' => 'An account with your billing email address already exists. Login to continue.'
            ]);

            $data             = $input['billing'];
            $data['password'] = $generated_password = random_chars(8);
            $user             = RegistrationController::createUser($data);
            event(new Registered($user));
            Auth::login($user);

            ShopManager::setCartUser($shoppingCart, $request);
        }

        if ($request->has('save_addresses_for_later')) {
            //ToDo: use saved address (via address_ID, selected from list) except for new users
            $input['billing']['type']  = Address::TYPE_BILLING;
            $input['shipping']['type'] = Address::TYPE_SHIPPING;
            $make_default              = $user->addresses()->count() == 0;

            $billingAddress  = AccountManager::createAddress($user, $input['billing'], $make_default);
            $shippingAddress = AccountManager::createAddress($user, $input['shipping'], $make_default);
        }

        $courier          = Courier::find($input['shipping_option']);
        $shipping_details = ShopManager::calculateShippingFees($courier, $shoppingCart->products, $input['shipping']['region']);

        $input['billing']['country']  = Country::find($input['billing']['country'])->name;
        $input['billing']['region']   = Region::find($input['billing']['region'])->name;
        $input['shipping']['country'] = Country::find($input['shipping']['country'])->name;
        $input['shipping']['region']  = Region::find($input['shipping']['region'])->name;

        $order = ShopManager::placeOrder($shoppingCart, $courier, $input['billing'], $input['shipping']);
        $order->update([
            'shipping_fees'    => $shipping_details['fees'],
            'net_total'        => ($order->net_total + $shipping_details['fees']),
            'shipping_details' => $shipping_details,
        ]);
        DB::commit();

        return [
            'status'   => true,
            'message'  => 'Your Order Has Been Placed Successfully. Proceed to Make Payment.',
            'redirect' => route('account.make-payment', ['order' => $order]),
        ];
    }

    public static function validateRequest(Request $request, $hasShippingMethod = false): array
    {
        $input = $request->validate([
            'billing'                => 'required|array',
            'billing.firstname'      => 'required|string|max:32',
            'billing.lastname'       => 'required|string|max:32',
            'billing.email'          => 'required|email:rfc,dns,spoof',
            'billing.company'        => 'nullable|string|max:255',
            'billing.country'        => 'required|exists:etc_countries,id',
            'billing.region'         => 'required|exists:etc_regions,id',
            'billing.street_address' => 'required|string|max:255',
            'billing.city'           => 'required|string|max:64',
            'billing.zip_code'       => 'required|digits_between:5,6',
            'billing.mobile_number'  => 'required|digits:11',
            'order_notes'            => 'nullable|max:1024',
            'products'               => 'required|array|min:1',
            'products.*'             => 'numeric|min:1',
        ]);
        if ($hasShippingMethod) {
            $input = array_merge($input, $request->validate([
                'shipping_option' => 'required|exists:core_couriers,id',
            ]));
        }

        if ($request->has('alternate_shipping_address')) {
            $input = array_merge($input, $request->validate([
                'shipping'                => 'required|array',
                'shipping.firstname'      => 'required|string|max:32',
                'shipping.lastname'       => 'required|string|max:32',
                'shipping.email'          => 'required|email:rfc,dns,spoof',
                'shipping.company'        => 'nullable|string|max:255',
                'shipping.country'        => 'required|exists:etc_countries,id',
                'shipping.region'         => 'required|exists:etc_regions,id',
                'shipping.street_address' => 'required|string|max:255',
                'shipping.city'           => 'required|string|max:64',
                'shipping.zip_code'       => 'required|digits_between:5,6',
                'shipping.mobile_number'  => 'required|digits:11',]));
        } else {
            $input['shipping'] = $input['billing'];
        }

        return $input;
    }
}