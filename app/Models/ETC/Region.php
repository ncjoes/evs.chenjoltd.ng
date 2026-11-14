<?php
declare(strict_types=1);

namespace App\Models\ETC;

use App\Models\Model;
use App\Traits\Models\FindByName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Region
 * @property \Illuminate\Support\Collection districts
 * @property mixed $name
 * @package App\Models\ETC
 */
class Region extends Model
{
    use FindByName;

    protected $table    = 'etc_regions';
    protected $fillable = [
        'country_id',
        'name',
        'capital',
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

    /**
     * @return array
     */
    public static function names(): array
    {
        return static::all()->pluck('name', 'id')->all();
    }

    /**
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * @return HasMany
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    /**
     * @return string
     */
    public function status()
    {
        return $this->is_active ? 'Yes' : 'No';
    }
}
