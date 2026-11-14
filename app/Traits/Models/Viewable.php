<?php
declare(strict_types=1);

namespace App\Traits\Models;

use App\Models\Logging\View;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection as Collection2;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Class Viewable
 *
 * @package App\Models\Traits
 */
trait Viewable
{

    /**
     * @return Collection2
     */
    public static function mostViewed($startDate = null, $stopDate = null)
    {
        $views = self::getViewsOrderedByCount(self::class, $startDate, $stopDate)->get();
        $items = collect();

        /**
         * @var View $view
         */
        foreach ($views as $view) {
            $item = self::find($view->viewable_id);
            if (is_object($item)) {
                $item->views_count = $view->view_count;
                $items->push($item);
            }
        }

        return $items;
    }

    /**
     * @param string $class
     *
     * @return Builder
     */
    public static function getViewsOrderedByCount($class, Carbon $startDate = null, Carbon $stopDate = null)
    {
        $o = (new $class);
        if (!method_exists($o, 'views')) {
            throw new InvalidArgumentException(get_class($o)." does not include Viewable trait");
        }
        /**
         * @var Builder $q
         */
        $q = DB::table('views')
               ->select(DB::raw('count(*) as view_count, viewable_id'))
               ->where('viewable_type', self::morphKey(get_class($o)))
               ->groupBy('viewable_id')
               ->orderBy('view_count', 'desc');
        if ($startDate) {
            $q = $q->where('viewed_at', '>=', $startDate);
        }
        if ($stopDate) {
            $q = $q->where('viewed_at', '<=', $stopDate);
        }

        return $q;
    }

    public function getUniqueViewsWithExtra($key, $value = null, $startDate = null, $stopDate = null)
    {
        $views = $this->getUniqueViews($startDate, $stopDate);
        $found = collect();
        foreach ($views as $view) {
            $extra = $view[0]->extras;
            if (is_array($extra) && !array_key_exists($key, $extra)) {
                continue;
            }

            if ($value && $extra[$key] !== $value) {
                continue;
            }

            $found->push($view[0]);
        }

        return $found;
    }

    /**
     * Get unique views
     *
     * @return Collection
     */
    public function getUniqueViews($startDate = null, $stopDate = null)
    {
        return $this->views($startDate, $stopDate)->get()->groupBy('bout_id');
    }

    /**
     * @return MorphMany
     */
    public function views(Carbon $startDate = null, Carbon $stopDate = null)
    {
        $views = $this->morphMany(View::class, 'viewable');
        if ($startDate) {
            $views = $views->where('viewed_at', '>=', $startDate);
        }
        if ($stopDate) {
            $views = $views->where('viewed_at', '<=', $stopDate);
        }

        return $views;
    }

    public function viewBouts($startDate = null, $stopDate = null)
    {
        $b = collect();
        foreach ($this->views($startDate, $stopDate)->get() as $view) {
            $bout = $view->bout;
            $b->put($bout->id, $bout);
        }

        return $b;
    }
}
