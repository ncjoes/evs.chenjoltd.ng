<?php
declare(strict_types=1);

namespace App\Models\Auth;

use App\Models\Model;
use App\Traits\Models\FindByName;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property \Illuminate\Database\Eloquent\Collection users
 */
class Role extends Model
{
    use FindByName;

    const ROOT   = '*';
    const ADMIN  = 'a';
    const EDITOR = 'e';

    //Project specific roles
    const CUSTOMER = 'c';

    protected $table    = 'auth_roles';
    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'auth_role_user');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'auth_permission_role');
    }
}
