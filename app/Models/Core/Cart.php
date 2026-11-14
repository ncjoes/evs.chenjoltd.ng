<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Models\Auth\User;
use App\Models\ETC\Currency;
use App\Models\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array $products
 * @property float $sub_total
 * @property integer $user_id
 * @property User $user
 */
class Cart extends Model
{
    const S_OPEN   = 1;
    const S_CLOSED = 0;

    protected $table = 'core_carts';

    protected $fillable = [
        'user_id',
        'tracking_id',
        'products',
        'sub_total',
        'status',
    ];

    protected $casts = [
        'products' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function updateSubTotal(): bool
    {
        $sub_total  = 0;
        $quantities = $this->products;

        foreach ($this->getProducts() as $product) {
            $sub_total += $product->price * $quantities[$product->id];
        }

        return $this->update(['sub_total' => $sub_total]);
    }

    public function getProducts(): Collection
    {
        return Product::query()->whereIn('id', array_keys($this->products))->get();
    }

    public function getSubTotalStr(): string
    {
        $default_currency = Currency::getDefault();

        return to_currency($this->sub_total, $default_currency->symbol, $default_currency->minor_unit);
    }
}
