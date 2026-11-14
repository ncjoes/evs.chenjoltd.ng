<?php
declare(strict_types=1);

namespace App\Models\Auth;

use App\Models\Model;
use App\Traits\Models\FindByName;

class Permission extends Model
{
    use FindByName;

    const ROOT = '*';

    protected $table = 'auth_permissions';

    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'auth_permission_user');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'auth_permission');
    }
}
