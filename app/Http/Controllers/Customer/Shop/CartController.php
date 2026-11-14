<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Shop;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Account\OrderController;
use App\Managers\ShopManager;
use App\Models\Core\Courier;
use App\Models\Core\Product;
use App\Models\ETC\Country;
use App\Models\ETC\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function view(Request $request)
    {
        return view('customer.shop.shopping-cart');
    }

    public function checkout(Request $request)
    {
        $countries = Country::activeOnly()->get();
        $regions   = Region::all();

        $shoppingCart = ShopManager::getCart($request);
        if (count($shoppingCart->products) == 0)
            return redirect()->route('shop.cart.view');

        return view('customer.shop.checkout', [
            'countries' => $countries,
            'regions'   => $regions,
        ]);
    }

    public function addItem(Request $request): array
    {
        $input = $request->validate([
            'product_id' => 'required|exists:core_products,id',
            'quantity'   => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        $shoppingCart = ShopManager::getCart($request);
        $product      = Product::find($input['product_id']);
        abort_unless($product->on_display, 404);

        $status = ShopManager::addToCart($shoppingCart, $product, $input['quantity']);
        DB::commit();

        return [
            'status'   => $status,
            'message'  => "{$product->name} has been added to your shopping cart.",
            //ToDo: use js to update views instead of reloading
            'redirect' => back()->getTargetUrl(),
            'data'     => [
                'new_product'            => $product,
                'new_product_quantity'   => $input['quantity'],
                'all_products'           => $shoppingCart->getProducts(),
                'all_product_quantities' => $shoppingCart->products,
                'sub_total'              => $shoppingCart->getSubTotalStr(),
                'products_count'         => $shoppingCart->getProducts()->count(),
            ]
        ];
    }

    public function removeItem(Request $request): array
    {
        $input = $request->validate([
            'product_id' => 'required|exists:core_products,id',
        ]);

        DB::beginTransaction();
        $shoppingCart = ShopManager::getCart($request);
        $product      = Product::find($input['product_id']);

        $status = ShopManager::removeFromCart($shoppingCart, $product);
        DB::commit();

        return [
            'status'   => $status,
            'message'  => "{$product->name} has been removed from your shopping cart.",
            //ToDo: use js to update views instead of reloading
            'redirect' => back()->getTargetUrl(),
            'data'     => [
                'removed_product'        => $product,
                'all_products'           => $shoppingCart->getProducts(),
                'all_product_quantities' => $shoppingCart->products,
                'sub_total'              => $shoppingCart->getSubTotalStr(),
                'products_count'         => $shoppingCart->getProducts()->count(),
            ]
        ];
    }

    public function updateItems(Request $request): array
    {
        $input = $request->validate([
            'products'   => 'required|array|min:1',
            'products.*' => 'numeric|min:1',
        ]);

        $productObjects = Product::findMany(array_keys($input['products']));
        $cartProducts   = [];

        foreach ($productObjects as $productObject) {
            $cartProducts[$productObject->id] = $input['products'][$productObject->id];
        }

        DB::beginTransaction();
        $shoppingCart = ShopManager::getCart($request);

        $status = ShopManager::updateCart($shoppingCart, $cartProducts);
        DB::commit();

        return [
            'status'   => $status,
            'message'  => 'Your shopping cart has been updated.',
            'redirect' => back()->getTargetUrl(),
            'data'     => [
                'all_products'           => $shoppingCart->getProducts(),
                'all_product_quantities' => $shoppingCart->products,
                'sub_total'              => $shoppingCart->getSubTotalStr(),
                'products_count'         => $shoppingCart->getProducts()->count(),
            ]
        ];
    }

    public function getShippingOptions(Request $request): array
    {
        $input = OrderController::validateRequest($request);

        $shoppingCart    = ShopManager::getCart($request);
        $active_couriers = Courier::activeOnly()->orderBy('cardinality')->get();

        $applicable_couriers = collect();
        foreach ($active_couriers as $courier) {
            $result = ShopManager::calculateShippingFees($courier, $shoppingCart->products, $input['shipping']['region']);
            if ($result) {
                $applicable_couriers->push([
                    'id'            => $courier->id,
                    'photo'         => $courier->photo_url,
                    'name'          => $courier->name,
                    'phone'         => $courier->phone,
                    'website'       => $courier->website,
                    'tracking_url'  => $courier->tracking_url,
                    'shipping_fees' => $result['fees'],
                    'delivery_time' => $result['time'],
                    'cardinality'   => $courier->cardinality,
                ]);
            }
        }

        $response = [
            'status'  => $status = (($cc = $applicable_couriers->count()) > 0),
            'message' => $status ? $cc . ' shipping options found.' : 'No suitable shipping options found for your address.',
        ];
        if ($status) {
            $response['data'] = $applicable_couriers;
        }

        return $response;
    }

}