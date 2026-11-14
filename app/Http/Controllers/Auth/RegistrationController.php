<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Managers\ShopManager;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Core\Setting;
use App\Traits\Controllers\RedirectPath;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class RegisterController
 * @package App\Http\Controllers\Auth
 */
class RegistrationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RedirectPath;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * @param Request $request
     * @param null $referrer
     * @return Factory|RedirectResponse|View
     */
    public function showRegistrationForm(Request $request, $referrer = null)
    {
        if (!($referrals_allowed = Setting::get(Setting::KEY_ALLOW_REFERRALS)) and !is_null($referrer)) {
            return redirect()->route('auth.register');
        }
        $referrer_obj = (!is_null($referrer) && is_object($referring_user = User::findByUUID($referrer))) ? $referring_user : null;

        return view('auth.register', [
            'referrer'          => $referrer_obj,
            'referrerAID'       => $referrer,
            'referrals_allowed' => $referrals_allowed,
            'pageTitle'         => 'Create an Account',
        ]);
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse|Redirector|Response
     */
    public function register(Request $request)
    {
        $input = $request->validate([
            'firstname'     => 'required|string|max:32',
            'lastname'      => 'required|string|max:32',
            'mobile_number' => 'required|string|unique:auth_users,mobile_number',
            'email'         => 'required|email:rfc,dns,spoof|max:255|unique:auth_users,email',
            'password'      => 'required|confirmed|min:6',
            'referrer'      => 'nullable|exists:auth_users,uuid',
            //'terms_and_conditions' => 'accepted',
        ]);

        $shoppingCart = ShopManager::getCart($request);

        $user = self::createUser($input);

        event(new Registered($user));

        Auth::login($user);

        ShopManager::setCartUser($shoppingCart, $request);

        $data['status']   = true;
        $data['message']  = Lang::get('auth.registration_ok');
        $data['redirect'] = $this->redirectPath();

        if ($request->wantsJson()) {
            return response()->json($data)->setStatusCode(201);
        }

        return redirect($data['redirect']);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     *
     * @return User
     */
    public static function createUser(array $data): User
    {
        DB::beginTransaction();
        $data['uuid']     = User::generateUUID();
        $data['password'] = bcrypt($data['password']);
        //$data['referrer_id'] = is_object($R = User::findByUUID($data['referrer'])) ? $R->id : null;
        $data['settings'] = User::defaultSettings();

        /**
         * @var User $user
         */
        $user = User::create($data);

        $customer_role = Role::findByName(Role::CUSTOMER);
        $user->roles()->attach($customer_role);
        DB::commit();

        return $user;
    }
}
