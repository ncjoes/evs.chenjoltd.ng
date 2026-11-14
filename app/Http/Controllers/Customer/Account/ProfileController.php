<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Account;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class ProfileController extends Controller
{
    use SetImage;

    public function showProfileUpdateForm(Request $request)
    {
        $genders = User::genders();

        return view('customer.account.personal-info', [
            'genders' => $genders,
        ]);
    }

    public function doProfileUpdate(Request $request): array
    {
        $user    = $request->user();
        $genders = implode(',', array_keys(User::genders()));

        $input = $request->validate($v_rules = [
            'firstname'     => 'required|max:255',
            'lastname'      => 'required|max:255',
            'mobile_number' => 'required|string|unique:auth_users,mobile_number,' . $user->id,
            'email'         => 'required|email:rfc,dns,spoof|max:255|unique:auth_users,email,' . $user->id,
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:' . $genders,
        ]);
        $user->update($input);

        return [
            'status'   => true,
            'message'  => 'Personal Info. Updated Successfully',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }

    public function doPasswordChange(Request $request): array
    {
        abort_unless($request->wantsJson(), 400, Lang::get('http-errors.400'));

        $this->validate($request, [
            'current_password' => 'required|min:6',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        /**
         * @var User $user
         */
        $user  = $request->user();
        $input = $request->input();

        if (crypt($input['current_password'], $user->password) === $user->password) {
            $user->update(['password' => bcrypt($input['new_password'])]);

            return [
                'message'  => 'Password Changed Successfully.',
                'status'   => true,
                'redirect' => back()->getTargetUrl(),
            ];
        }

        return [
            'message' => 'Current password is incorrect.',
            'status'  => false,
        ];
    }

    /**
     * @param Request $request
     *
     * @return array
     * @throws \Exception
     */
    public function setImage(Request $request): array
    {
        return $this->doSetImage($request, $request->user());
    }
}