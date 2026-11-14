<?php
declare(strict_types=1);

namespace App\Traits\Models;

use Carbon\Carbon;

trait HasBirthDate
{
    public function getBirthMonthAttribute()
    {
        return is_object($this->getBirthDate()) ? $this->getBirthDate()->month : null;
    }

    /**
     * @return Carbon
     */
    public abstract function getBirthDate();

    public function getBirthDayAttribute()
    {
        return is_object($this->getBirthDate()) ? $this->getBirthDate()->day : null;
    }

    public function getBirthYearAttribute()
    {
        return is_object($this->getBirthDate()) ? $this->getBirthDate()->year : null;
    }
}
