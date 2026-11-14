<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\CMS\Faq;
use App\Models\CMS\Page;
use App\Models\CMS\Post;
use App\Models\CMS\Redirect;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Courier;
use App\Models\Core\Order;
use App\Models\Core\Product;
use App\Models\Core\Review;
use App\Models\ETC\Country;
use App\Models\ETC\Currency;
use App\Models\ETC\Region;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dc        = Currency::getDefault();
        $dc_symbol = $dc->symbol;

        $stats = [
            //ROW 1
            'order'   => [
                'unpaid_count'  => ($unpaidOrders = Order::findByStatus(Order::S_UNPAID))->count(),
                'unpaid_amount' => to_currency($unpaidOrders->sum('net_total'), $dc_symbol, $dc->minor_unit),

                'paid_count'  => ($paid_orders = Order::findByStatus(Order::S_PAYMENT_OK))->count(),
                'paid_amount' => to_currency($paid_orders->sum('net_total'), $dc_symbol, $dc->minor_unit),

                'shipped_count'  => ($shipped_orders = Order::findByStatus(Order::S_SHIPPED_OUT))->count(),
                'shipped_amount' => to_currency($shipped_orders->sum('net_total'), $dc_symbol, $dc->minor_unit),

                'delivered_count'  => ($delivered_orders = Order::findByStatus(Order::S_DELIVERED))->count(),
                'delivered_amount' => to_currency($delivered_orders->sum('net_total'), $dc_symbol, $dc->minor_unit),
            ],

            //ROW 2
            'product' => [
                'net_count'        => Product::query()->count(),
                'on_display_count' => Product::onDisplay()->count(),
            ],

            'user' => [
                'net_count'    => User::query()->count(),
                'active_count' => Order::query()->pluck('user_id')->unique()->count(),
            ],

            'location' => [
                'country_count' => Country::activeOnly()->count(),
                'region_count'  => Region::activeOnly()->count(),
            ],

            //ROW 3
            'review'   => [
                'net_count'       => Review::query()->count(),
                'published_count' => Review::published()->count(),
            ],

            'category' => [
                'net_count' => Category::query()->count(),
            ],

            'brand' => [
                'net_count' => Brand::query()->count(),
            ],

            'courier'            => [
                'net_count'    => Courier::query()->count(),
                'active_count' => Courier::activeOnly()->count(),
            ],

            //ROW 4
            'blog_post_count'    => Post::query()->count(),
            'support_faq_count'  => Faq::query()->count(),
            'support_page_count' => Page::query()->count(),
            'url_redirect_count' => Redirect::query()->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
        ]);
    }
}
