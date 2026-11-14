<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Managers\NotificationManager;
use App\Managers\ShopManager;
use App\Models\Auth\User;
use App\Models\Core\Setting;
use App\Traits\Controllers\RedirectPath;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class LoginController
 *
 * @package App\Http\Controllers\Auth
 */
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use RedirectPath;

    /**
     * Show the application's login form.
     *
     * @return Factory|View
     */
    public function showLoginForm()
    {
        return view('auth.login', [
            'pageTitle' => 'Login to Your Account',
        ]);
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function processLoginRequest(LoginRequest $request)
    {
        $shoppingCart = ShopManager::getCart($request);

        $request->authenticate();

        $request->session()->regenerate();

        ShopManager::setCartUser($shoppingCart, $request);

        if ($request->wantsJson()) {
            return [
                'status'   => true,
                'message'  => Lang::get('auth.login_ok'),
                'redirect' => $this->redirectPath(),
            ];
        }

        return redirect($this->redirectPath());
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        $shoppingCart = ShopManager::getCart($request);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        ShopManager::setCartUser($shoppingCart, $request);

        return redirect()->back();
    }


    /**
     * @return Factory|View
     */
    public function show2FAuthForm()
    {
        $app_name = Setting::get(Setting::KEY_ORG_NAME);

        return view('auth.authorize', [
            '_pageTitle' => 'Authorize Login |' . $app_name,
        ]);
    }

    /**
     * @param Request $request
     * @return array|RedirectResponse
     * @throws ValidationException
     */
    public function authorizeLogin(Request $request)
    {
        $this->validate($request, [
            'authorization_code' => 'required',
        ]);
        $real_code = session()->get('loginAuthCode');
        $user_code = $request->input('authorization_code');
        $status    = ($real_code == $user_code);
        if ($status) {
            session()->forget('loginAuthCode');
        }
        $message = ($status ? 'Login Authorized.' : "Incorrect code. Try again.");
        $arr     = [
            'status'   => $status,
            'message'  => $message,
            'redirect' => ($status ? $this->redirectPath() : redirect()->back()->getTargetUrl()),
        ];

        if ($request->wantsJson()) {
            return $arr;
        }

        return redirect($arr['redirect'])->with(Arr::except($arr, 'redirect'));
    }

    /**
     * @param Request $request
     *
     * @return array|Response
     */
    protected function sendLoginResponse(Request $request)
    {
        if ($request->wantsJson()) {
            $request->session()->regenerate();
            session()->put('last_access', now());

            $this->clearLoginAttempts($request);

            return $this->authenticated($request, $this->guard()->user())
                ?: ['status' => true, 'message' => Lang::get('auth.login_ok'), 'redirect' => $this->redirectPath()];
        }

        return parent::callAction('sendLoginResponse', [$request]);
    }

    /**
     * @param Request $request
     * @param User|Authenticatable $user
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->getSetting(Setting::KEY_ENABLE_2FA) && Setting::get(Setting::KEY_ENABLE_2FA) && $user->hasVerifiedEmail()) {
            self::send2FAuthCode($request);
        }
    }

    /**
     * @param Request $request
     * @return array|RedirectResponse
     */
    public static function send2FAuthCode(Request $request)
    {
        /**
         * @var User $user
         */
        $user = Auth::user();
        $code = session()->has('loginAuthCode') ? session()->get('loginAuthCode') : random_number(6);
        session()->flash('overrideNotificationPreference', true);
        $response = NotificationManager::send2FAuthCode($user, $code);
        $message  = ($response['status'] ? 'Authorization code has been sent to your email.' : $response['message']);
        $arr      = [
            'status'   => $response['status'],
            'message'  => $message,
            'redirect' => ($response['status'] ? route('auth.2fa.authorize') : redirect()->back()->getTargetUrl()),
        ];

        if ($response['status']) {
            session()->put('loginAuthCode', $code);
        }

        if ($request->wantsJson()) {
            return $arr;
        }

        return redirect($arr['redirect'])->with(Arr::except($arr, 'redirect'));
    }

    /**
     * @param Request $request
     *
     * @return Response
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        if ($request->wantsJson()) {
            $data['status']  = false;
            $data['message'] = Lang::get('auth.failed');

            return $data;
        }

        //return 'bad';
        return parent::callAction('sendFailedLoginResponse', [$request]);
    }
}
