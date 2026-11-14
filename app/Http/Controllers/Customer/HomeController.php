<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Product;
use App\Models\Core\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function show(Request $request)
    {
        $featuredCategories = Category::query()->has('products')->inRandomOrder()->take(3)->get();
        $topProducts        = Product::onDisplay()->orderByDesc('popularity')->take(12)->get();
        $recentReviews      = Review::published()->orderByDesc('created_at')->take(5)->get();
        $brands             = Brand::query()->inRandomOrder()->get();

        return view('customer.shop.home', [
            'featuredCategories' => $featuredCategories,
            'topProducts'        => $topProducts,
            'recentReviews'      => $recentReviews,
            'brands'             => $brands,
        ]);
    }
}
