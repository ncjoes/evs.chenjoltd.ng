<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Models\Auth\User;
use App\Models\ETC\Country;
use App\Models\ETC\Region;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string type
 * @property User user
 * @property boolean is_default
 * @property Region $region
 * @property Country $country
 */
class Address extends Model
{
    use HasFactory;

    const TYPE_BILLING  = 'B';
    const TYPE_SHIPPING = 'S';

    protected $table = 'core_addresses';

    protected $fillable = [
        'user_id',
        'type',
        'firstname',
        'lastname',
        'email',
        'company',
        'country_id',
        'region_id',
        'street_address',
        'city',
        'zip_code',
        'mobile_number',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function getSummary(): array
    {
        $data            = $this->attributesToArray();
        $data['country'] = $this->country->name;
        $data['region']  = $this->region->name;

        return self::summarize($data);
    }

    public static function types(): array
    {
        return [
            self::TYPE_BILLING  => 'Billing Address',
            self::TYPE_SHIPPING => 'Shipping Address',
        ];
    }

    public function getTypeName(): string
    {
        return self::types()[$this->type];
    }

    public function getEditUrlAttribute(): string
    {
        return route('account.edit-address', ['address' => $this->getRouteKey()]);
    }

    public function isDefaultBillingAddress(): bool
    {
        return ($this->type == self::TYPE_BILLING and $this->is_default);
    }

    public function isDefaultShippingAddress(): bool
    {
        return ($this->type == self::TYPE_SHIPPING and $this->is_default);
    }

    public function makeDefault($bool = false): bool
    {
        return $this->update(['is_default' => $bool]);
    }

    public static function summarize(array $arr): array
    {
        return [
            $arr['firstname'] . ' ' . $arr['lastname'],
            $arr['company'],
            $arr['street_address'],
            $arr['city'] . ', ' . $arr['zip_code'],
            $arr['region'],
            $arr['country'],
            $arr['mobile_number'],
        ];
    }
}
