<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\Core\Courier;
use App\Models\Core\Route;
use App\Models\ETC\Region;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourierController extends Controller
{
    use SetImage;

    public function manage(Request $request)
    {
        $couriers = Courier::query()->orderBy('cardinality')->paginate(25);

        return view('admin.courier.manage', [
            'couriers' => $couriers,
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.courier.create', []);
    }

    public function update(Request $request, Courier $courier)
    {
        $regions          = Region::all();
        $billing_measures = Route::billingMeasures();

        return view('admin.courier.update', [
            'courier'          => $courier,
            'regions'          => $regions,
            'billing_measures' => $billing_measures,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'name'         => 'required|max:32',
            'phone'        => 'required|numeric',
            'website'      => 'nullable|string',
            'tracking_url' => 'nullable|url',
        ]);

        $input['cardinality'] = Courier::query()->count() + 1;

        $courier = Courier::create($input);

        return [
            'status'   => true,
            'message'  => 'Courier Created Successfully!',
            'redirect' => $courier->edit_url,
        ];
    }

    public function doUpdate(Request $request, Courier $courier): array
    {
        $input = $request->validate([
            'name'         => 'required|max:32',
            'phone'        => 'required|numeric',
            'website'      => 'nullable|string',
            'tracking_url' => 'nullable|url',
            'cardinality'  => 'required|numeric',
        ]);

        $input['is_active'] = $request->has('is_active');

        if ($input['is_active'] and (is_null($courier->photo) or $courier->routes()->count() == 0)) {
            return [
                'status'  => false,
                'message' => 'Photo and minimum of 1 route is required to activate a Courier.',
            ];
        }

        $courier->update($input);

        return [
            'status'   => true,
            'message'  => 'Courier updated.',
            'redirect' => $courier->edit_url,
        ];
    }

    /**
     * @param Request $request
     * @param \App\Models\Core\Courier $courier
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    public function setImage(Request $request, Courier $courier): array
    {
        return $this->doSetImage($request, $courier);
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['delete', 'activate', 'de-activate'];
        $this->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:core_couriers,id',
        ]);

        $input    = $request->input();
        $couriers = Courier::whereIn('id', $input['ids']);
        $affected = 0;

        DB::beginTransaction();
        switch ($input['action']) {
            case 'delete':
                /**
                 * @var Courier $courier
                 */
                foreach ($couriers->get() as $courier) {
                    if ($courier->orders()->count() == 0) {
                        $courier->routes()->delete();
                        $courier->delete();
                        $affected++;
                    } else {
                        DB::rollBack();

                        return [
                            'status'   => false,
                            'message'  => $courier->name . ' has Order records and can not be deleted',
                            'redirect' => redirect()->back()->getTargetUrl(),
                        ];
                    }
                }
                break;
            case 'activate':
                foreach ($couriers->where('is_active', false)->get() as $courier) {
                    $courier->update(['is_active' => true]);
                    $affected++;
                }
                break;
            case 'de-activate':
                foreach ($couriers->where('is_active', true)->get() as $courier) {
                    $courier->update(['is_active' => false]);
                    $affected++;
                }
                break;
        }
        DB::commit();

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }

    public function createRoute(Request $request, Courier $courier): array
    {
        $input = $request->validate([
            'code'                  => 'required|alpha_dash|unique:core_routes,code',
            'originating_regions'   => 'required|array|min:1',
            'originating_regions.*' => 'exists:etc_regions,id',
            'destination_regions'   => 'required|array|min:1',
            'destination_regions.*' => 'exists:etc_regions,id',
            'delivery_time'         => 'required|numeric|min:1',
            'billing_measure'       => 'required|in:' . implode(',', array_keys(Route::billingMeasures())),
            'unit_price'            => 'required|numeric|min:0',
        ]);

        $route = $courier->routes()->create($input);

        return [
            'status'   => true,
            'message'  => 'Route Added Successfully!',
            'redirect' => $courier->edit_url,
        ];
    }

    public function deleteRoute(Request $request, Courier $courier): array
    {
        $input = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:core_routes,id',
        ]);

        $affected = $courier->routes()->whereIn('id', $input['ids'])->delete();

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}