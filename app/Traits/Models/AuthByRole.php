<?php
declare(strict_types=1);

namespace App\Traits\Models;

use App\Models\Auth\Role;

trait AuthByRole
{
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'auth_role_user', 'user_id', 'role_id');
    }

    public function hasRole($roleName)
    {
        $roleName = explode('|', $roleName);

        return ($this->roles()->whereIn('name', $roleName)->count());
    }

    public function isRoot()
    {
        return $this->hasRole(Role::ROOT);
    }

    public function isAdmin()
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isEditor()
    {
        return $this->hasRole(Role::EDITOR);
    }

    public function isCustomer()
    {
        return $this->hasRole(Role::CUSTOMER);
    }
}
