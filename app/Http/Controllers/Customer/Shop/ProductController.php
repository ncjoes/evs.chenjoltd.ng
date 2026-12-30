<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Shop;

use App\Http\Controllers\Controller;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request, Category $category = null)
    {
        $sortOrders = [
            'newest'     => 'Newest',
            'popularity' => 'Most Popular',
            'price_asc'  => 'Lowest Price',
            'price_desc' => 'Highest Price',
        ];
        $categories = Category::query()->pluck('id')->all();
        $brands     = Brand::query()->pluck('id')->all();
        $min_price  = Product::query()->min('price');
        $max_price  = Product::query()->max('price');

        $query['sort']      = $request->query('sort', old('sort', array_key_first($sortOrders)));
        $query['category']  = $request->query('category', old('category', $categories));
        $query['brand']     = $request->query('brand', old('brand', $brands));
        $query['min_price'] = $request->query('min_price', old('min_price', $min_price));
        $query['max_price'] = $request->query('max_price', old('max_price', $max_price));
        $query['search']    = $request->query('search', old('search'));

        if (is_object($category)) {
            $query['category'] = [$category->id];
        }

        $results = Product::onDisplay();
        $results = $results->whereIn('category_id', $query['category'])
                           ->whereIn('brand_id', $query['brand'])
                           ->whereBetween('price', [$query['min_price'], $query['max_price']])
                           ->where('name', 'LIKE', '%' . $query['search'] . '%');

        switch ($query['sort']) {
            case 'popularity':
            {
                $results->orderByDesc('popularity')->orderByDesc('manufacture_year');
                break;
            }
            case 'price_asc':
            {
                $results = $results->orderBy('price');
                break;
            }
            case 'price_desc':
            {
                $results = $results->orderByDesc('price');
                break;
            }
            case 'newest':
            default:
            {
                //$results = $results->orderByDesc('manufacture_year')->orderByDesc('popularity');
                $results = $results->inRandomOrder();
                break;
            }
        }

        $net_count    = Product::onDisplay()->count();
        $result_count = $results->count();
        $results      = self::applySimplePagination($request->only(['per_page']), $results, $per_page);
        session()->flashInput($query);

        return view('customer.shop.products-index', [
            'results'      => $results,
            'net_count'    => $net_count,
            'result_count' => $result_count,
            'per_page'     => $per_page,
            'category'     => $category,
            'sortOrders'   => $sortOrders,
            'min_price'    => $min_price,
            'max_price'    => $max_price,
            'query'        => $query,
        ]);
    }

    public function view(Request $request, Product $product)
    {
        abort_unless($product->on_display or (is_object($user = $request->user()) and $user->isAdmin()), 404);
        $reviews          = $product->publishedReviews()->orderByDesc('created_at')->paginate(3);
        $similar_products = $product->category->products()->inRandomOrder()->take(4)->get();

        return view('customer.shop.product-view', [
            'product'          => $product,
            'reviews'          => $reviews,
            'similar_products' => $similar_products,
        ]);
    }

    public function review(Request $request, Product $product)
    {

    }
}