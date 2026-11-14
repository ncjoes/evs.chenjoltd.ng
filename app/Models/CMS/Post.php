<?php
declare(strict_types=1);

namespace App\Models\CMS;

use App\Interfaces\HasImageAttributes;
use App\Models\Model;
use App\Traits\Models\FindBySlug;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property bool is_published
 * @property array $tags
 * @property string $edit_url
 */
class Post extends Model implements HasImageAttributes
{
    use HasFactory;
    use FindBySlug;
    use SoftDeletes;
    use HasImageAttribute;

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'content',
        'cover_photo',
        'category',
        'tags',
        'author_name',
        'allow_comments',
        'published_at',
        'is_published',
    ];

    protected $casts    = [
        'published_at' => 'date',
        'deleted_at'   => 'datetime',
        'is_published' => 'boolean',
        'tags'         => 'array',
    ];

    protected $table    = 'cms_posts';

    /**
     * @param null $count
     * @param null $paginate
     * @return Collection
     */
    public static function recent($count = null, $paginate = null)
    {
        /**
         * @var Builder
         */
        $Q = static::where('is_published', true)->latest('published_at');
        if (is_int($paginate)) {
            return $Q->simplePaginate($paginate);
        }

        return is_null($count) ? $Q->get() : $Q->take($count)->get();
    }

    public static function imageDir($attribute): string
    {
        return 'public' . DS . 'posts' . DS . ($attribute == 'cover_photo' ? 'cover' : 'thumb');
    }

    public static function defaultImage($attribute): string
    {
        return ($attribute == 'cover_photo') ? 'post-cover.png' : 'post-thumb.png';
    }

    /**
     * @return bool
     */
    public function isPublished(): bool
    {
        return $this->is_published;
    }

    public function getTagsStr($joiner = ', '): string
    {
        return implode($joiner, $this->tags);
    }

    public function getUrlAttribute(): string
    {
        return route('blog.post.view', ['post' => $this->getRouteKey()]);
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.post.update', ['post' => $this->slug]);
    }

    public function getCoverUrlAttribute(): string
    {
        return asset($this->getImageUrl('cover_photo'));
    }

    public function getThumbUrlAttribute(): string
    {
        return asset($this->getImageUrl('thumb_photo'));
    }
}
