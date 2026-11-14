<?php
declare(strict_types=1);

namespace App\Models\Auth;

use App\Models\Core\Address;
use App\Models\Core\Cart;
use App\Models\Core\Order;
use App\Models\Core\Product;
use App\Models\Core\Setting;
use App\Traits\Models\AuthByPermission;
use App\Traits\Models\AuthByRole;
use App\Traits\Models\FindByUUID;
use App\Traits\Models\HasSettings;
use App\Traits\Models\ModelHelpers;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property mixed password
 * @property mixed $id
 * @property mixed $uuid
 * @property mixed $gender
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use ModelHelpers;
    use HasFactory;
    use Notifiable;
    use FindByUUID;
    use HasSettings;
    use AuthByRole;
    use AuthByPermission;

    const GENDER_MALE   = 'M';
    const GENDER_FEMALE = 'F';
    const GENDER_OTHER  = 'X';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'firstname',
        'lastname',
        'date_of_birth',
        'gender',
        'mobile_number',
        'email',
        'password',
        'referrer_id',
        'settings',
        'email_verified_at',
    ];
    protected $table    = 'auth_users';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'settings'          => 'json',
    ];

    /**
     * @var null
     */
    protected static $defaultSettings = null;

    /**
     * @return string
     */
    public static function generateUUID(): string
    {
        return self::makeUUID(4, 6);
    }

    /**
     * @return array
     */
    public static function defaultSettings(): ?array
    {
        $keys = [
            Setting::KEY_ENABLE_2FA,
            Setting::KEY_USE_2FA_LOGIN,
            Setting::KEY_USE_2FA_UPDATE,
            Setting::KEY_USE_2FA_WITHDRAWAL,
            Setting::KEY_ENABLE_NOTIFICATIONS,
        ];

        return is_null(self::$defaultSettings)
            ? Setting::whereIn('key', $keys)->pluck('value', 'key')->all()
            : self::$defaultSettings;
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishes(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'core_wishes');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function getDefaultBillingAddress()
    {
        return $this->addresses()->where(['type' => Address::TYPE_BILLING, 'is_default' => true])->first();
    }

    public function getDefaultShippingAddress()
    {
        return $this->addresses()->where(['type' => Address::TYPE_SHIPPING, 'is_default' => true])->first();
    }

    public static function genders(): array
    {
        return [
            self::GENDER_MALE   => 'Male',
            self::GENDER_FEMALE => 'Female',
            self::GENDER_OTHER  => 'X-Others',
        ];
    }

    public function getGenderStr(): string
    {
        return self::genders()[$this->gender];
    }
}
