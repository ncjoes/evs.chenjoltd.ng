<?php
declare(strict_types=1);

namespace App\Models\CMS;

use App\Interfaces\HasImageAttributes;
use App\Models\Model;
use App\Traits\Models\FindBySlug;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;

/**
 * @property bool is_published
 * @property bool system_defined
 * @property string slug
 * @property string title
 * @property string edit_url
 * @property integer id
 */
class Page extends Model implements HasImageAttributes
{
    use HasFactory;
    use FindBySlug;
    use SoftDeletes;
    use HasImageAttribute;

    const SLUG_OVERVIEW = 'overview';

    protected $table    = 'cms_pages';

    protected $fillable = [
        'cardinality',
        'slug',
        'title',
        'summary',
        'content',
        'cover_photo',
        'thumb_photo',
        'system_defined',
        'show_in_menu',
        'show_in_footer',
        'is_published',
    ];

    protected $casts    = [
        'system_defined' => 'boolean',
        'show_in_menu'   => 'boolean',
        'show_in_footer' => 'boolean',
        'is_published'   => 'boolean',
        'deleted_at'   => 'datetime',
    ];

    /**
     * @param int $count
     * @param int $paginate
     *
     * @return Collection
     */
    public static function recent($count = null, $paginate = null): Collection
    {
        /**
         * @var Builder
         */
        $Q = static::where('is_published', true)->latest('published_at');
        if (is_int($paginate)) {
            return $Q->paginate($paginate);
        }

        return is_null($count) ? $Q->take(10)->get() : $Q->take($count)->get();
    }

    public static function published($count = null, $paginate = null)
    {
        /**
         * @var Builder
         */
        $Q = static::where('is_published', true)->orderBy('cardinality', 'desc');
        if (is_int($paginate)) {
            return $Q->paginate($paginate);
        }

        return is_null($count) ? $Q->take(10)->get() : $Q->take($count)->get();
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'posts' . DS . ($attribute == 'cover_photo' ? 'cover' : 'thumb');
    }

    public static function defaultImage($attribute): string
    {
        return ($attribute == 'cover_photo' ? 'page-cover.png' : 'page-thumb.png');
    }

    public function getCoverUrlAttribute(): string
    {
        return asset($this->getImageUrl('cover_photo'));
    }

    public function getThumbUrlAttribute(): string
    {
        return asset($this->getImageUrl('thumb_photo'));
    }

    /**
     * @return bool
     */
    public function isPublished(): bool
    {
        return $this->is_published;
    }

    public function update(array $attributes = [], array $options = []): bool
    {
        return $this->system_defined
            ? parent::update(Arr::except($attributes, ['slug']), $options)
            : parent::update($attributes, $options);
    }

    public function getUrlAttribute(): string
    {
        return route('support.page', ['page' => $this->slug]);
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.page.update', ['page' => $this->slug]);
    }
}
