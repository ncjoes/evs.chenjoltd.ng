<?php
declare(strict_types=1);

namespace App\Traits\Controllers;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Auth;

trait RedirectPath
{
    public function redirectPath(): string
    {
        $redirect = route('shop.home');
        /**
         * @var User $user
         */
        if (is_object($user = Auth::user())) {
            if ($user->hasRole(Role::CUSTOMER)) {
                $redirect = route('shop.home');
            } elseif ($user->hasRole(Role::ADMIN . '|' . Role::ROOT . '|' . Role::EDITOR)) {
                $redirect = route('admin.home');
            }
        }

        return redirect()->intended($redirect)->getTargetUrl();
    }
}
