<?php
declare(strict_types=1);

namespace App\Managers;

use App\Models\Auth\User;
use App\Models\Core\Address;

abstract class AccountManager
{
    public static function createAddress(User $user, array $data, bool $make_default = false)
    {
        $data['user_id']    = $user->id;
        $data['country_id'] = $data['country'];
        $data['region_id']  = $data['region'];
        $data['is_default'] = $make_default;

        return Address::create($data);
    }
}