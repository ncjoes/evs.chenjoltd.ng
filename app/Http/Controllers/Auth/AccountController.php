<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Core\Channel;
use App\Models\Core\Setting;
use App\Traits\Controllers\SetImage;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use function Illuminate\Support\Facades\Hash;

/**
 * Class AccountController
 * @package App\Http\Controllers\Core\Member
 */
class AccountController extends Controller
{
    use SetImage;

    /**
     * @param Request $request
     *
     * @return Factory|View
     */
    public function profileUpdate(Request $request)
    {
        $withdrawal_channels = Channel::forWithdrawals()->get();

        return view('auth.account.profile', [
            'channels' => $withdrawal_channels,
        ]);
    }

    public function securitySettings(Request $request)
    {
        /**
         * @var User $user
         */
        $user          = $request->user();
        $authenticator = new GoogleAuthenticator();
        $secret        = $user->two_fa_secret;
        if (is_null($secret)) {
            $secret = $authenticator->generateSecret();
            $user->update(['two_fa_secret' => $secret]);
            $user->refresh();
        }
        $image_url = $authenticator->getUrl($user->username, config('app.domain'), $secret);
        $settings  = $user->getSettings();

        return view('auth.account.settings', [
            'image_url'        => $image_url,
            'challenge_secret' => $secret,
            'settings'         => $settings,
            'is2fa_enabled'    => $user->getSetting(Setting::KEY_ENABLE_2FA),
        ]);
    }

    /**
     * @param Request $request
     *
     * @return array
     * @throws ValidationException
     */
    public function doProfileUpdate(Request $request): array
    {
        $this->validate($request, $v_rules = [
            'fullname'         => 'required|max:255',
            'wallet_addresses' => 'required|array'
        ]);

        /**
         * @var User $user
         */
        $user  = $request->user();
        $input = $request->input();

        if (!empty($input['new_password'])) {
            $this->validate($request, [
                'new_password' => 'required|min:6|confirmed',
            ]);
            $input['password'] = Hash::make($input['new_password']);
        }

        $user->update(Arr::only($input, ['fullname', 'password', 'wallet_addresses']));

        return [
            'status'   => true,
            'message'  => 'Profile updated successfully',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }

    /**
     * @param Request $request
     *
     * @return array
     * @throws ValidationException
     */
    public function doSettingsUpdate(Request $request): array
    {
        abort_unless($request->wantsJson(), 400, Lang::get('http-errors.400'));

        $status  = false;
        $message = 'An error occurred!';

        $this->validate($request, [
            'action' => 'required|in:enable2fa,update_settings',
            'code'   => 'required|numeric',
        ]);
        /**
         * @var User $user
         */
        $user          = $request->user();
        $input         = $request->all();
        $authenticator = new GoogleAuthenticator();

        if (!$authenticator->checkCode($user->two_fa_secret, $input['code'])) {
            $message = "Incorrect Authentication Code!";
        } else {
            switch ($input['action']) {
                case 'enable2fa':
                    {
                        $settings                          = $user->getSettings();
                        $settings[Setting::KEY_ENABLE_2FA] = true;
                        $status                            = $user->update(['settings' => $settings]);
                    }
                    break;
                case 'update_settings':
                    {
                        $this->validate($request, ['settings' => 'required|array|min:1']);

                        $settings = [];
                        foreach ($input['settings'] as $key => $value) {
                            $setting = Setting::find($key);
                            if (is_object($setting)) {
                                $this->validate($request->merge($input['settings']), [$key => $setting->validation_rules]);
                                $settings[$key] = Setting::parseValue($setting, $value, true);
                            }
                        }
                        $status = $user->update(['settings' => array_merge($user->getSettings(), $settings)]);
                    }
                    break;
            }
        }

        return [
            'status'   => $status,
            'message'  => $status ? 'Changes saved successfully.' : $message,
            'redirect' => $status ? redirect()->back()->getTargetUrl() : null,
        ];
    }
}

