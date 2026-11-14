<?php
declare(strict_types=1);

namespace App\Models\CMS;

use App\Models\Model;
use App\Traits\Models\FindBySlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string slug
 */
class Redirect extends Model
{
    use HasFactory;
    use FindBySlug;

    protected $table = 'cms_redirects';

    protected $fillable = [
        'slug',
        'destination',
    ];

    public function getEditUrlAttribute(): string
    {
        return route('admin.redirect.update', ['redirect' => $this->slug]);
    }
}
