<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Models\ModelHelpers;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;

/**
 * Class Model
 *
 * @package App\Models
 * @property integer $id
 * @method static create(array $array)
 * @method static where(...$args) : Illuminate\Database\Eloquent\Builder
 */
abstract class Model extends EloquentModel
{
    use ModelHelpers;
    use HasFactory;

    protected static $handlers = [
        'creating' => [],
        'created'  => [],
        'deleting' => [],
        'deleted'  => [],
        'updating' => [],
        'updated'  => [],
    ];

    function __construct(array $attributes = [])
    {
        //Boot traits
        $methods = get_class_methods($this);
        foreach ($methods as $method) {
            if (Str::endsWith($method, 'TraitBoot')) {
                $this->$method();
            }
        }

        parent::__construct($attributes);
    }

    protected static function boot()
    {
        static::creating(function ($object) {
            return self::executeHandlers($object, self::$handlers['creating'], true);
        });

        static::created(function ($object) {
            self::executeHandlers($object, self::$handlers['created']);
        });

        static::deleting(function ($object) {
            return self::executeHandlers($object, self::$handlers['deleting'], true);
        });

        static::deleted(function ($object) {
            self::executeHandlers($object, self::$handlers['deleted']);
        });

        static::updating(function ($object) {
            return self::executeHandlers($object, self::$handlers['updating'], true);
        });

        static::updated(function ($object) {
            self::executeHandlers($object, self::$handlers['updated']);
        });

        return parent::boot();
    }

    private static function executeHandlers($object, $handlers, $returns = false)
    {
        $return = true;
        foreach ($handlers as $key => $handler) {
            $result = $handler($object);
            if (!isset($result) && $returns) {
                throw new Exception("Handler $key returned null, true or false expected.");
            } else {
                $return &= $result;
            }
        }

        return $return;
    }

    protected static function addModelHandler($event, $closure, $name = null)
    {
        if ($name) {
            self::$handlers[$event][$name] = $closure;
        } else {
            self::$handlers[$event][] = $closure;
        }
    }

    protected static function removeModelHandler($event, $name)
    {
        unset(self::$handlers[$event][$name]);
    }

    public function cleanUp()
    {
        if (method_exists($this, 'deletePhoto')) {
            //Unlink photo
            $this->deletePhoto();

            //Unlink thumbnail
            $this->deleteThumbnail();
        }
    }

}
