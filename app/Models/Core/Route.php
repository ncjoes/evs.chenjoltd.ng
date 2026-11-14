<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Models\ETC\Currency;
use App\Models\ETC\Region;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $billing_measure
 * @property float $unit_price
 * @property array $destination_regions
 * @property array $originating_regions
 * @property int $delivery_time
 */
class Route extends Model
{
    use HasFactory;

    const BM_WEIGHT = 'weight';
    const BM_VOLUME = 'volume';
    const BM_ITEM   = 'item';

    protected $table = 'core_routes';

    protected $fillable = [
        'code',
        'courier_id',
        'originating_regions',
        'destination_regions',
        'delivery_time',
        'billing_measure',
        'unit_price',
    ];
    protected $casts    = [
        'originating_regions' => 'json',
        'destination_regions' => 'json',
    ];

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function origins()
    {
        return Region::whereIn('id', $this->originating_regions);
    }

    public function destinations()
    {
        return Region::whereIn('id', $this->destination_regions);
    }

    public function getBillingMeasureLabel(): string
    {
        return strtoupper($this->billing_measure) . ' (' . self::billingMeasures()[$this->billing_measure] . ')';
    }

    public function getUnitPriceStr(): string
    {
        $DC = Currency::getDefault();

        return to_currency($this->unit_price, $DC->symbol, $DC->minor_unit);
    }

    public static function billingMeasures(): array
    {
        return [
            self::BM_ITEM   => 'Qty',
            self::BM_WEIGHT => 'KG',
            self::BM_VOLUME => 'M3',
        ];
    }
}