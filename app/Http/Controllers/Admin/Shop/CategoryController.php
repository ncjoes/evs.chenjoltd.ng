<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\Core\Category;
use App\Models\Core\Route;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    use SetImage;

    public function create(Request $request)
    {
        $billing_measures = Route::billingMeasures();

        return view('admin.category.create', [
            'billing_measures' => $billing_measures,
        ]);
    }

    public function manage(Request $request)
    {
        $categories = Category::query()->orderBy('name')->paginate(25);

        return view('admin.category.manage', [
            'm_categories' => $categories,
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $billing_measures = Route::billingMeasures();

        return view('admin.category.update', [
            'category'         => $category,
            'billing_measures' => $billing_measures,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'name'            => 'required|max:32',
            'billing_measure' => 'required|in:' . implode(',', array_keys(Route::billingMeasures())),
        ]);

        $input['cardinality'] = Category::query()->count() + 1;
        $input['slug']        = Category::makeUniqueSlug($input['name']);

        $category = Category::create($input);

        return [
            'status'   => true,
            'message'  => 'Category Created Successfully!',
            'redirect' => $category->edit_url,
        ];
    }

    public function doUpdate(Request $request, Category $category): array
    {
        $input = $request->validate([
            'name'            => 'required|max:32',
            'cardinality'     => 'required|numeric',
            'billing_measure' => 'required|in:' . implode(',', array_keys(Route::billingMeasures())),
        ]);

        $category->update($input);

        return [
            'status'   => true,
            'message'  => 'Category updated.',
            'redirect' => $category->edit_url,
        ];
    }

    /**
     * @param Request $request
     * @param Category $category
     * @return array
     * @throws \Exception
     */
    public function setImage(Request $request, Category $category): array
    {
        return $this->doSetImage($request, $category);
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
        $categories = Category::query()->whereIn('id', $input['ids']);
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
