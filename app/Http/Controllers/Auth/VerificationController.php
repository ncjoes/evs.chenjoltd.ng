<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Managers\NotificationManager;
use App\Models\Auth\User;
use App\Traits\Controllers\RedirectPath;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;

/**
 * Class VerificationController
 * @package App\Http\Controllers\Auth
 */
class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be resent if the user did not receive the original email message.
    |
    */

    use VerifiesEmails;
    use RedirectPath;

    /**
     * Show the email verification notice.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function show(Request $request)
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect($this->redirectPath())
            : view('auth.verify', ['pageTitle' => 'Verify Your Email Address']);
    }

    /**
     * Mark the authenticated user's email address as verified.
     *
     * @param Request $request
     *
     * @return RedirectResponse|Redirector
     * @throws AuthorizationException
     */
    public function verify(Request $request)
    {
        /**
         * @var User $user
         */
        if (!is_object($user = User::find($request->route('id')))) {
            throw new AuthorizationException;
        }

        if (!hash_equals((string)$request->get('hash'), sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if ($user->hasVerifiedEmail()) {
            return redirect($this->redirectPath());
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect($this->redirectPath())->with('verified', true);
    }

    /**
     * @inheritDoc
     * @throws ValidationException
     */
    public function resend(Request $request)
    {
        /**
         * @var User $user
         */
        $user = $request->user();
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($this->redirectPath());
        }

        $this->validate($request, [
            'email' => 'required|max:255|email|unique:auth_users,email,' . $user->id,
        ]);
        $user->update(['email' => $request->input('email')]);

        session()->flash('overrideNotificationPreference', true);
        $response = NotificationManager::sendEmailVerificationRequest($user);
        session()->flash('resent', $response['status']);
        session()->flash('message', $response['message']);

        return redirect()->back();
    }
}
