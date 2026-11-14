<?php
declare(strict_types=1);

namespace App\Traits\Models;

use Illuminate\Support\Arr;

trait FindByUUID
{
    protected static function makeUUID($alphas, $numerals): string
    {
        $UUID = self::makeUID($alphas, $numerals);
        if (is_object(self::findByUUID($UUID))) {
            return self::makeUUID($alphas, $numerals);
        }

        return $UUID;
    }

    protected static function makeUID($alphas, $numerals, $ordered = true): string
    {
        $alphabets = range('A', 'H') + range('J', 'N') + range('P', 'Z');
        $numbers   = range(1, 9, 1);
        if ($ordered) {
            shuffle($numbers);
            shuffle($alphabets);
            $UUID = implode('', Arr::random($alphabets, $alphas)) . implode('', Arr::random($numbers, $numerals));
        } else {
            $arr = array_merge(Arr::random($numbers, $numerals), Arr::random($alphabets, $alphas));
            shuffle($arr);
            $UUID = implode('', $arr);
        }

        return $UUID;
    }

    public static function findByUUID($uuid)
    {
        return static::findByColumn('uuid', $uuid)->first();
    }

    public function update(array $attributes = [], array $options = []): bool
    {
        return parent::update(Arr::except($attributes, ['uuid']), $options);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
