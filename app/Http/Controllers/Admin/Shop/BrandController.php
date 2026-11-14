<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Rules\Utf8Encoded;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    use SetImage;

    public function create(Request $request)
    {
        return view('admin.brand.create');
    }

    public function manage(Request $request)
    {
        $brands = Brand::query()->orderBy('name')->paginate(25);

        return view('admin.brand.manage', [
            'brands' => $brands,
        ]);
    }

    public function update(Request $request, Brand $brand)
    {
        return view('admin.brand.update', [
            'brand' => $brand,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'name'    => ['required', 'string', 'max:64', new Utf8Encoded],
            'website' => 'required|string',
        ]);

        $input['slug'] = Brand::makeUniqueSlug(strip_tags($input['name']));

        $brand = Brand::create($input);

        return [
            'status'   => true,
            'message'  => 'Created Successfully!',
            'redirect' => $brand->edit_url,
        ];
    }

    public function doUpdate(Request $request, Brand $brand): array
    {
        $input = $request->validate([
            'name'    => ['required', 'string', 'max:64', new Utf8Encoded],
            'website' => 'required|string',
        ]);

        $input['slug'] = Brand::makeUniqueSlug(strip_tags($input['name']), $brand);
        $brand->update($input);

        return [
            'status'   => true,
            'message'  => 'Brand Info. Updated.',
            'redirect' => $brand->edit_url,
        ];
    }

    /**
     * @param Request $request
     * @param \App\Models\Core\Brand $brand
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    public function setImage(Request $request, Brand $brand): array
    {
        return $this->doSetImage($request, $brand);
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['delete'];
        $this->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:core_categories,id',
        ]);

        $input      = $request->input();
        $categories = Category::whereIn('id', $input['ids']);
        $affected   = 0;

        DB::beginTransaction();
        switch ($input['action']) {
            case 'delete':
                foreach ($categories->get() as $category) {
                    if ($category->products()->count() == 0) {
                        $category->delete();
                        $affected++;
                    } else {
                        DB::rollBack();

                        return [
                            'status'   => false,
                            'message'  => $category->name . ' has Product records and can not be deleted',
                            'redirect' => redirect()->back()->getTargetUrl(),
                        ];
                    }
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
}
