<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Core\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * @param array $query
     * @param string|Builder $builder
     * @param array $filters
     * @param array $exclude
     * @return Builder
     */
    protected static function applyFilters(array $query, $builder, array $filters = [], array $exclude = [])
    {
        $exclude = array_merge($exclude, ['per_page', 'page', '_filters']);
        foreach ($query as $attr => $value) {
            if (is_null($value) or in_array($attr, $exclude)) continue;
            $filter  = array_key_exists($attr, $filters) ? $filters[$attr] : '=';
            $builder = self::applyFilter($query, $builder, $attr, $filter);
        }

        return $builder;
    }

    /**
     * @param array $query
     * @param string|Builder $builder
     * @param $attr
     * @param string $filter
     * @return Builder
     */
    protected static function applyFilter(array $query, $builder, $attr, $filter = "=")
    {
        $value = $query[$attr];
        if (is_object($builder)) {
            if ($filter == 'LIKE' && !is_array($value)) {
                $builder = $builder->where($attr, 'LIKE', '%' . $value . '%');
            } elseif ($filter == '=' && is_array($value)) {
                $builder = $builder->whereIn($attr, $value);
            } else {
                $builder = $builder->where($attr, $filter, $value);
            }
        } elseif (is_string($builder) && class_exists($builder)) {
            if ($filter == 'LIKE' && !is_array($value)) {
                $builder = $builder::where($attr, 'LIKE', '%' . $value . '%');
            } elseif ($filter == '=' && is_array($value)) {
                $builder = $builder::whereIn($attr, $value);
            } else {
                $builder = $builder::where($attr, $filter, $value);
            }
        }

        return $builder;
    }

    /**
     * @param array $query
     * @param string|Builder $builder
     * @param $per_page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator | \Illuminate\Support\Collection
     */
    protected static function applyPagination(array $query, $builder, &$per_page)
    {
        $per_page = Setting::get(Setting::KEY_RECORDS_PER_PAGE, 16);
        $per_page = array_key_exists('per_page', $query) ? $query['per_page'] : $per_page;

        return is_object($builder) ? $builder->paginate($per_page)->appends($query) : collect();
    }

    /**
     * @param array $query
     * @param string|Builder $builder
     * @param $per_page
     * @return \Illuminate\Contracts\Pagination\Paginator|\Illuminate\Support\Collection
     */
    protected static function applySimplePagination(array $query, $builder, &$per_page)
    {
        $per_page = Setting::get(Setting::KEY_RECORDS_PER_PAGE, 16);
        $per_page = array_key_exists('per_page', $query) ? $query['per_page'] : $per_page;

        return is_object($builder) ? $builder->simplePaginate($per_page)->appends($query) : collect();
    }
}
