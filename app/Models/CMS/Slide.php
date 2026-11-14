<?php
declare(strict_types=1);

namespace App\Models\CMS;

use App\Interfaces\HasImageAttributes;
use App\Models\Model;
use App\Traits\Models\HasImageAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property integer id
 */
class Slide extends Model implements HasImageAttributes
{
    use HasFactory;
    use HasImageAttribute;
    use SoftDeletes;

    protected $table    = 'cms_slides';

    protected $fillable = [
        'title',
        'description',
        'photo',
        'action_url',
        'action_label',
        'cardinality',
    ];

    protected $casts    = [
        'deleted_at'   => 'datetime',
    ];

    public static function imageDir($attribute = 'photo'): string
    {
        return 'public' . DS . 'slides';
    }

    public static function defaultImage($attribute = 'photo'): string
    {
        return 'slide.jpg';
    }

    public function getPhotoUrlAttribute(): string
    {
        return asset($this->getImageUrl('photo'));
    }

    public function getEditUrlAttribute(): string
    {
        return route('admin.slide.update', ['slide' => $this->id]);
    }

}
