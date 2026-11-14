<?php
declare(strict_types=1);

namespace App\Traits\Models;

use Illuminate\Database\Query\Builder;

trait FindByStatus
{
    /**
     * @param $status
     *
     * @return Builder
     */
    public static function findByStatus($status)
    {
        if (is_array($status)) {
            return static::whereIn('status', $status);
        }

        return static::findByColumn('status', $status);
    }
}