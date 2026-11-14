<?php
declare(strict_types=1);

namespace App\Traits\Models;

trait FindByISO2
{
    /**
     * @param $code
     *
     * @return self
     */
    public static function findByISO2($code)
    {
        return static::findByColumn('iso2', $code)->first();
    }
}