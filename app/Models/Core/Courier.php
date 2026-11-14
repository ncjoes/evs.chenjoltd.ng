<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Interfaces\HasImageAttributes;
use App\Models\ETC\Currency;
use App\Models\Model;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property boolean $is_active
 * @property \Illuminate\Database\Eloquent\Collection $categories
 * @property mixed $edit_url
 * @property mixed $unit_prize
 * @property mixed $photo
 * @property mixed $name
 * @method static whereIn(string $string, mixed $ids)
 */
class Courier extends Model implements HasImageAttributes
{
    use HasFactory;
    use HasImageAttribute;

    protected $table = 'core_couriers';

    protected $fillable = [
        'photo',
        'name',
        'phone',
        'website',
        'tracking_url',
        'cardinality',
        'is_active',
    ];
    protected $casts    = [
        'is_active' => 'boolean'
    ];

    /**
     * @return Builder
     */
    public static function activeOnly(): Builder
    {
        return self::where(['is_active' => true]);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getUnitPriceStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->unit_prize, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getPrizingStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->unit_prize, $default_currency->symbol, $default_currency->minor_unit) . '/ KG';
    }

    /**
     * @return string
     */
    public function status(): string
    {
        return $this->is_active ? 'Yes' : 'No';
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'categories' . DS . $attribute;
    }

    public static function defaultImage($attribute): string
    {
        return 'courier.png';
    }

    public function getPhotoUrlAttribute(): string
    {
        return asset($this->getImageUrl('photo'));
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.courier.update', ['courier' => $this->getRouteKey()]);
    }
}