<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Interfaces\HasImageAttributes;
use App\Models\Model;
use App\Traits\Models\FindBySlug;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $edit_url
 * @property mixed $billing_measure
 */
class Category extends Model implements HasImageAttributes
{
    use HasFactory;
    use FindBySlug;
    use HasImageAttribute;

    protected $fillable = [
        'parent_id',
        'cardinality',
        'name',
        'slug',
        'photo',
        'billing_measure',
    ];
    protected $table    = 'core_categories';

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getBillingMeasureLabel(): string
    {
        return strtoupper($this->billing_measure) . ' (' . Route::billingMeasures()[$this->billing_measure] . ')';
    }

    public function getPublicUrlAttribute(): string
    {
        return route('shop.product.index', ['category' => $this->getRouteKey()]);
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'categories' . DS . $attribute;
    }

    public static function defaultImage($attribute): string
    {
        return 'category.png';
    }

    public function getPhotoUrlAttribute(): string
    {
        return asset($this->getImageUrl('photo'));
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.category.update', ['category' => $this->getRouteKey()]);
    }
}
