<?php
declare(strict_types=1);

namespace App\Traits\Models;

use App\Models\Auth\Permission;

trait AuthByPermission
{
    public function hasPermission($permissionName)
    {
        $permissionName = explode('|', $permissionName);
        $permissionName += ['*'];

        return ($this->permissions()->whereIn('name', $permissionName)->count());
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'auth_permission_user');
    }
}
