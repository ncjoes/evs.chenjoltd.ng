<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Models\Auth\User;
use App\Models\ETC\Currency;
use App\Models\Model;
use App\Traits\Models\FindByStatus;
use App\Traits\Models\FindByUUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property float $net_total
 * @property float $shipping_fees
 * @property float $taxes
 * @property float $discount
 * @property float $sub_total
 * @property mixed $uuid
 * @property mixed $status
 * @property User $user
 */
class Order extends Model
{
    use HasFactory;
    use FindByUUID;
    use FindByStatus;

    const S_CANCELED    = 7;
    const S_HOLDING     = 6;
    const S_UNPAID      = 5;
    const S_PAYMENT_OK  = 4;
    const S_SHIPPED_OUT = 3;
    const S_DELIVERED   = 1;

    protected $table = 'core_orders';

    protected $fillable = [
        'user_id',
        'uuid',
        'products_count',
        'sub_total',
        'discount',
        'taxes',
        'shipping_fees',
        'net_total',
        'billing_address',
        'shipping_address',
        'order_notes',
        'courier_id',
        'tracking_code',
        'payment_details',
        'shipping_details',
        'status',
        'paid_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $dates = [
        'paid_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'billing_address'  => 'array',
        'shipping_address' => 'array',
        'payment_details'  => 'array',
        'shipping_details' => 'array',
    ];

    /**
     * @param $user_uuid
     * @return string
     */
    public static function generateUUID($user_uuid): string
    {
        $random_characters = self::makeUID(3, 5, false);
        $uuid              = $user_uuid . '-' . $random_characters;

        if (is_object(self::findByUUID($uuid))) {
            return self::generateUUID($user_uuid);
        }

        return $uuid;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'core_order_products')->withPivot(['quantity']);
    }

    public function getSubTotalStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->sub_total, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getDiscountStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->discount, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getTaxesStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->taxes, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getShippingFeesStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->shipping_fees, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getNetTotalStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->net_total, $default_currency->symbol, $default_currency->minor_unit);
    }

    public function getPaymentMethod(): array
    {
        $data    = [];
        $details = $this->payment_details;
        if (is_array($details) and sizeof($details)) {
            switch ($details['channel']) {
                case 'card':
                {
                    $data = [ucwords($details['card_type']) . ' Debit/Credit Card'];
                    break;
                }
                case 'bank':
                {
                    $data = [$details['bank'] . ', ' . $details['country_code']];
                    break;
                }
            }
        } else {
            $data = ['n/a'];
        }

        return $data;
    }

    public function getDetailsUrlAttribute(): string
    {
        return route('account.order-details', ['order' => $this]);
    }

    public function getAdminUrlAttribute(): string
    {
        return route('admin.order.view', ['order' => $this]);
    }

    public function getStatusStr(): string
    {
        return self::statuses()[$this->status];
    }

    public static function statuses(): array
    {
        return [
            self::S_UNPAID      => 'Awaiting-Payment',
            self::S_PAYMENT_OK  => 'Payment-Received',
            self::S_SHIPPED_OUT => 'Shipped',
            self::S_DELIVERED   => 'Delivered',
            self::S_HOLDING     => 'On-hold',
            self::S_CANCELED    => 'Canceled',
        ];
    }
}