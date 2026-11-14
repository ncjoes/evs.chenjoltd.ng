<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Traits\Controllers\RedirectPath;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;

/**
 * Class ResetPasswordController
 * @package App\Http\Controllers\Auth
 */
class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    //use ResetsPasswords;
    use RedirectPath;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * @inheritDoc
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with([
                'token'      => $request->token,
                'email'      => $request->email,
                'PAGE_TITLE' => 'Reset Password',
            ]
        );
    }

    /**
     * @inheritDoc
     */
    protected function sendResetResponse($response)
    {
        if (request()->wantsJson()) {
            return ['status' => true, 'message' => ($response), 'redirect' => $this->redirectPath()];
        }

        return redirect($this->redirectPath())->with('status', ($response));
    }

    /**
     * @inheritDoc
     */
    protected function sendResetFailedResponse(Request $request, $response)
    {
        if ($request->wantsJson()) {
            return ['status' => false, 'message' => ($response)];
        }

        return redirect()->back()
                         ->withInput($request->only('email'))
                         ->withErrors(['email' => ($response)]);
    }
}
