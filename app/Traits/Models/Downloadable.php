<?php
declare(strict_types=1);

namespace App\Traits\Models;

use App\Models\Log\Download;

trait Downloadable
{
    public function downloads()
    {
        return $this->morphMany(Download::class, 'downloadable');
    }
}
