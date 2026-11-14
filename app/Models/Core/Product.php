<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Interfaces\HasImageAttributes;
use App\Interfaces\HasMedia;
use App\Models\CMS\Media;
use App\Models\ETC\Currency;
use App\Models\Model;
use App\Traits\Models\FindBySlug;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @method static Builder onDisplay()
 * @method static find(mixed $product_id)
 * @property float price
 * @property integer id
 * @property mixed $meta_data
 * @property Category $category
 * @property boolean $on_display
 * @property mixed $badge
 * @property string $photo1
 * @property string $photo2
 * @property mixed $edit_url
 */
class Product extends Model implements HasImageAttributes, HasMedia
{
    use HasFactory;
    use HasImageAttribute;
    use FindBySlug;
    use InteractsWithMedia;

    protected $table = 'core_products';

    protected $fillable = [
        'slug',
        'sku',
        'photo1',
        'photo2',
        'name',
        'price',
        'description',
        'badge',
        'category_id',
        'brand_id',
        'manufacture_year',
        'popularity',
        'weight',
        'dimensions',
        'meta_data',
        'on_display',
    ];

    protected $casts = [
        'meta_data'  => 'array',
        'on_display' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function publishedReviews(): HasMany
    {
        return $this->reviews()->where(['is_published' => true]);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'core_order_products')->withPivot(['quantity']);
    }

    public function scopeOnDisplay($query)
    {
        return $query->where('on_display', 1);
    }

    public function getPrizeStr(): string
    {
        $defaultCurrency = Currency::getDefault();
        $symbol          = $defaultCurrency->symbol;
        $decimal_places  = $defaultCurrency->minor_unit;

        return to_currency($this->price, $symbol, $decimal_places);
    }

    public function getMetas(): array
    {
        return (array)$this->meta_data;
    }

    /**
     * @throws \Exception
     */
    public function hasBadge(): bool
    {
        return !is_null($this->badge);
    }

    public function getRating()
    {
        return $this->reviews()->average('score');
    }

    public function isOnDisplay(): string
    {
        return $this->on_display ? 'YES' : 'NO';
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'products' . DS . $attribute;
    }

    public static function defaultImage($attribute): string
    {
        return 'product.png';
    }

    public function getPhoto1UrlAttribute(): string
    {
        return asset($this->getImageUrl('photo1'));
    }

    public function getPhoto2UrlAttribute(): string
    {
        return asset($this->getImageUrl('photo2'));
    }

    public function getMediaDeleteUrl(Media $media): string
    {
        return route('admin.product.media.delete', [
            'product' => $this->getRouteKey(),
            'media'   => $media->getRouteKey(),
        ]);
    }

    public function getPublicUrlAttribute(): string
    {
        return route('shop.product.view', ['product' => $this->getRouteKey()]);
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.product.update', ['product' => $this->getRouteKey()]);
    }

    public function getMetaDataAsTextAttribute(): string
    {
        if (is_array($this->meta_data)) {
            $metaDataText = '';
            foreach ($this->meta_data as $key => $value) {
                $metaDataText .= ucfirst(str_replace('_', ' ', $key)) . ': ' . $value . "\n";
            }

            return trim($metaDataText);
        }

        return '';
    }

    public static function parseMetaData(string$text): array
    {
        $metaDataArray = [];
        $lines         = explode("\n", $text);
        foreach ($lines as $line) {
            if (str_contains($line, ':')) {
                [$key, $val] = explode(':', $line, 2);
                $metaDataArray[str_replace(' ', '_', strtolower(trim($key)))] = trim($val);
            }
        }
        
        return $metaDataArray;
    }
}
