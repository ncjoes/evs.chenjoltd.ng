<?php
declare(strict_types=1);

namespace App\Models\Core;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static published() : \Illuminate\Database\Eloquent\Builder
 */
class Review extends Model
{
    use HasFactory;

    protected $table = 'core_reviews';

    protected $fillable = [
        'product_id',
        'reviewer_name',
        'reviewer_email',
        'score',
        'title',
        'content',
        'is_published',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }
}