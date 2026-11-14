<?php
declare(strict_types=1);

namespace App\Models\CMS;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property integer id
 * @method static withTrashed()
 */
class Faq extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'cms_faqs';

    protected $fillable = [
        'group',
        'cardinality',
        'question',
        'answer',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'deleted_at'   => 'datetime',
    ];

    public function getEditUrlAttribute(): string
    {
        return route('admin.faq.update', ['faq' => $this->id]);
    }

    /**
     * @return string
     */
    public function status(): string
    {
        return $this->is_published ? 'Published' : 'Not-Published';
    }
}