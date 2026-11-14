<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\CMS\Media;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Product;
use App\Rules\Utf8Encoded;
use App\Traits\Controllers\ManageMedia;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use SetImage;
    use ManageMedia;

    public function create(Request $request)
    {
        $categories = Category::all();
        $brands     = Brand::all();

        return view('admin.product.create', [
            'categories' => $categories,
            'brands'     => $brands,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $categories = Category::all();
        $brands     = Brand::all();

        return view('admin.product.update', [
            'categories' => $categories,
            'brands'     => $brands,
            'product'    => $product,
        ]);
    }

    public function manage(Request $request)
    {
        $search = $request->query('search', '');
        //ToDo: search by multiple categories and brands
        $category   = Category::find($request->query('category'));
        $brand      = Brand::find($request->query('brand'));
        $on_display = $request->query('on_display');
        $per_page   = $request->query('per_page', 30);

        $categories = Category::all();
        $brands     = Brand::all();

        $results = Product::query()->orderBy('name');
        $results = is_object($category) ? $results->where('category_id', $category->id) : $results;
        $results = is_object($brand) ? $results->where('brand_id', $brand->id) : $results;
        $results = !is_null($on_display) ? $results->where('on_display', $on_display) : $results;
        $results = !is_null($search) ? $results->where('name', 'LIKE', '%' . $search . '%') : $results;

        $net_count    = Product::count();
        $result_count = $results->count();
        $results      = $results->paginate($per_page);

        return view('admin.product.manage', [
            'products'     => $results,
            'net_count'    => $net_count,
            'result_count' => $result_count,
            'categories'   => $categories,
            'brands'       => $brands,
            'filter'       => [
                'search'     => $search,
                'category'   => is_object($category) ? $category->id : null,
                'brand'      => is_object($brand) ? $brand->id : null,
                'on_display' => $on_display,
                'per_page'   => $per_page,
            ],
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'name'             => ['required', 'string', 'max:255', new Utf8Encoded],
            'price'            => 'required|numeric',
            'description'      => 'required|string',
            'category'         => 'required|exists:core_categories,id',
            'brand'            => 'required|exists:core_brands,id',
            'manufacture_year' => 'required|digits:4',
            'popularity'       => 'nullable|numeric|min:0|max:100',
            'badge'            => 'nullable|string|max:16',
            'weight'           => 'nullable|numeric|min:0',
            'dimensions'       => 'nullable|string|max:255',
        ]);

        $input['slug']        = Product::makeUniqueSlug(strip_tags($input['name']).'-'.$input['manufacture_year']);
        $input['category_id'] = $input['category'];
        $input['brand_id']    = $input['brand'];
        $input['popularity']  = $input['popularity'] ?? 0;
        $input['meta_data']   = [];
        /**
         * @var Product $pubilcation
         */
        $product = Product::create($input);

        return [
            'status'   => true,
            'message'  => 'Product added to Catalogue.',
            'redirect' => $product->edit_url,
        ];
    }

    public function doUpdate(Request $request, Product $product): array
    {
        $input = $request->validate([
            'name'             => ['required', 'string', 'max:255', new Utf8Encoded],
            'price'            => 'required|numeric',
            'description'      => 'required|string',
            'category'         => 'required|exists:core_categories,id',
            'brand'            => 'required|exists:core_brands,id',
            'manufacture_year' => 'required|digits:4',
            'popularity'       => 'nullable|numeric|min:0|max:100',
            'badge'            => 'nullable|string|max:16',
            'weight'           => 'nullable|numeric|min:0',
            'dimensions'       => 'nullable|string|max:255',
            'meta_data'        => 'nullable|string',
        ]);

        $input['slug']        = Product::makeUniqueSlug(strip_tags($input['name']).'-'.$input['manufacture_year'], $product);
        $input['category_id'] = $input['category'];
        $input['brand_id']    = $input['brand'];
        $input['on_display']  = $request->has('on_display');
        $input['meta_data']   = Product::parseMetaData($input['meta_data'] ?? '');

        if ($input['on_display'] and (is_null($product->photo1) or is_null($product->photo2))) {
            return [
                'status'  => false,
                'message' => 'Please upload cover photos .',
            ];
        }

        $product->update($input);

        return [
            'status'   => true,
            'message'  => 'Product Information has been updated.',
            'redirect' => $product->edit_url,
        ];
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['delete', 'remove-from-display', 'add-to-display'];
        $this->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:core_products,id',
        ]);

        $input    = $request->input();
        $items    = Product::query()->whereIn('id', $input['ids']);
        $affected = 0;

        switch ($input['action']) {
            case 'delete':
                foreach ($items->get() as $product) {
                    if ($product->orders()->count() == 0) {
                        $product->delete();
                        $affected++;
                    }
                }
                break;

            case 'add-to-display':
                $affected = $items->where('on_display', false)->update(['on_display' => true]);
                break;

            case 'remove-from-display':
                $affected = $items->where('on_display', true)->update(['on_display' => false]);
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function setImage(Request $request, Product $product): array
    {
        return $this->doSetImage($request, $product);
    }

    public function uploadMedia(Request $request, Product $product): array
    {
        return $this->doUploadMedia($request, $product);
    }

    public function deleteMedia(Request $request, Product $product, Media $media): array
    {
        abort_unless($product->is($media->model), 403);

        return [$media->name => $media->delete()];
    }

}