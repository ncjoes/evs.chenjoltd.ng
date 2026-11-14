<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Interfaces\HasImageAttributes;
use App\Models\Model;
use App\Traits\Models\FindBySlug;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model implements HasImageAttributes
{
    use HasFactory;
    use HasImageAttribute;
    use FindBySlug;

    protected $table = 'core_brands';

    protected $fillable = [
        'slug',
        'name',
        'photo',
        'website',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'brands' . DS . $attribute;
    }

    public static function defaultImage($attribute): string
    {
        return 'brand.png';
    }

    public function getPhotoUrlAttribute(): string
    {
        return asset($this->getImageUrl('photo'));
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.brand.update', ['brand' => $this->getRouteKey()]);
    }
}
