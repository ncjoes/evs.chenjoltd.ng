<?php
declare(strict_types=1);

namespace App\Providers;

use App\Managers\ShopManager;
use App\Models\CMS\Page;
use App\Models\CMS\Post;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Product;
use App\Models\Core\Setting;
use App\Models\ETC\Currency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['*'], function ($view) {
            $pages = Page::published();
            $posts = Post::recent(6);

            $view->with([
                'pages'             => $pages,
                'primePage'         => $pages->first(),
                'recentPosts'       => $posts,
                'org_name'          => Setting::get(Setting::KEY_ORG_NAME),
                'org_description'   => Setting::get(Setting::KEY_ORG_DESCRIPTION),
                'contactEmail'      => Setting::get(Setting::KEY_CONTACT_EMAIL),
                'contactPhone'      => Setting::get(Setting::KEY_CONTACT_PHONE),
                'contactAddress'    => Setting::get(Setting::KEY_CONTACT_ADDRESS),
                'googleMapsLink' => Setting::get(Setting::KEY_GOOGLE_MAPS_LINK),
                'facebook_address'  => Setting::get(Setting::KEY_HANDLE_FACEBOOK),
                'twitter_address'   => Setting::get(Setting::KEY_HANDLE_TWITTER),
                'instagram_address' => Setting::get(Setting::KEY_HANDLE_INSTAGRAM),
                'linkedin_address'  => Setting::get(Setting::KEY_HANDLE_LINKEDIN),
                'whatsapp_number'   => Setting::get(Setting::KEY_HANDLE_WHATSAPP),
                'g_analytics_id'    => Setting::get(Setting::KEY_GOOGLE_ANALYTIC_ID),
                'livechat_service'  => Setting::get(Setting::KEY_LIVECHAT_SERVICE),
                'livechat_key'      => Setting::get(Setting::KEY_LIVECHAT_API_KEY),
                'headerLogoSetting' => Setting::find(Setting::KEY_SITE_LOGO_1),
                'footerLogoSetting' => Setting::find(Setting::KEY_SITE_LOGO_2),
            ]);

            if (!Auth::guest()) {
                $user = request()->user();
                $view->with(['user' => $user]);
            }
        });

        View::composer(['layouts.customer', '_components.product-card', '_components.features-strip', 'customer.shop.*'], function ($view) {
            $shoppingCart    = ShopManager::getCart(request());
            $categories      = Category::query()->has('products')->orderBy('cardinality')->orderBy('name')->get();
            $brands          = Brand::query()->has('products')->orderBy('name')->get();
            $brands_with_photos = Brand::query()->has('products')->whereNotNull('photo')->inRandomOrder()->get();
            $defaultCurrency = Currency::getDefault();
            $products_count  = Product::onDisplay()->count();

            $view->with([
                //shop
                'shoppingCart'    => $shoppingCart,
                'categories'      => $categories,
                'brands'          => $brands,
                'brands_with_photos' => $brands_with_photos,
                'defaultCurrency' => $defaultCurrency,
                'products_count'  => $products_count,
            ]);
        });
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
    }
}
