<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\ETC\Country;
use App\Models\ETC\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegionController extends Controller
{
    public function manage(Request $request)
    {
        $search   = $request->get('search', '');
        $status   = (boolean)$request->get('status', true);
        $country  = $request->get('country');
        $per_page = $request->get('per_page', 50);

        $results = Region::where('is_active', $status);
        $results = !is_null($country) ? $results->where('country_id', $country) : $results;
        $results = strlen((string)$search) ? $results->where('name', 'LIKE', '%' . $search . '%') : $results;

        $countries = Country::all();

        $net_count    = Country::count();
        $result_count = $results->count();
        $results      = $results->orderBy('country_id')->orderBy('name')->paginate($per_page);

        return view('admin.region.manage', [
            'results'      => $results,
            'net_count'    => $net_count,
            'result_count' => $result_count,
            'countries'    => $countries,
            'statuses'     => [
                1 => 'Yes',
                0 => 'No',
            ],
            'filter'       => [
                'search'   => $search,
                'status'   => $status,
                'country'  => $country,
                'per_page' => $per_page,
            ],
        ]);
    }

    /**
     * @param Request $request
     * @return array
     * @throws ValidationException
     */
    public function doManage(Request $request): array
    {
        $valid_actions = ['activate', 'deactivate'];
        $input         = $request->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:etc_regions,id',
        ]);

        $regions  = Region::whereIn('id', $input['ids']);
        $affected = 0;

        DB::beginTransaction();
        switch ($input['action']) {
            case 'activate':
                $affected = $regions->update(['is_active' => true]);
                break;
            case 'deactivate':
                $affected = $regions->update(['is_active' => false]);
                break;
        }
        DB::commit();

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
