<?php
declare(strict_types=1);

namespace App\Traits\Models;

use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * Class ModelHelpers
 *
 * @package App\Models\Traits
 */
trait ModelHelpers
{
    /**
     * @param null $class
     *
     * @return mixed
     */
    public static function morphKey($class = null)
    {
        $morphMap = array_flip(Relation::morphMap());

        return $morphMap[$class ?: static::class];
    }

    /**
     * @param $key
     *
     * @return mixed
     */
    public static function morphClass($key)
    {
        $morphMap = Relation::morphMap();

        return $morphMap[$key];
    }

    /**
     * @param $column
     * @param $value
     *
     * @return mixed
     */
    public static function findByColumn($column, $value)
    {
        return is_array($value) ? self::whereIn($column, $value) : self::where($column, $value);
    }

    /**
     * @return array
     */
    public function getTableColumns(): array
    {
        return $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());
    }

}
