<?php
declare(strict_types=1);

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Customer\Account\AddressController;
use App\Http\Controllers\Customer\Account\OrderController;
use App\Http\Controllers\Customer\Account\PaymentController;
use App\Http\Controllers\Customer\Account\ProfileController;
use App\Http\Controllers\Customer\Account\WishController;
use App\Http\Controllers\Customer\BlogController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\Shop\CartController;
use App\Http\Controllers\Customer\Shop\CheckoutController;
use App\Http\Controllers\Customer\Shop\ProductController;
use App\Http\Controllers\Customer\SupportController;
use App\Http\Controllers\Debugger;
use App\Models\Auth\Role;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

$AppDomain = get_domain(env('APP_URL'));

Route::group(['domain' => $AppDomain], function () {
    Debugger::routes();

    Route::group(['as' => 'auth.', 'middleware' => ['auth' => 'guest']], function () {
        Route::get('register', [RegistrationController::class, 'showRegistrationForm'])->name('register');
        Route::post('register', [RegistrationController::class, 'register'])->name('register');

        /*
        Route::get('/email/verify', function () {
            return view('auth.verify-email');
        })->middleware('auth')->name('verification.notice');
        */

        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'processLoginRequest'])->name('login');
        Route::post('logout', [LoginController::class, 'logout'])->middleware(['auth' => 'auth'])->name('logout');

        Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.link');
        Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.reset');
    });

    Route::group(['as' => 'admin.', 'prefix' => '~admin'], function () {
        Route::group(['middleware' => ['auth', 'role:' . Role::ROOT . '|' . Role::ADMIN]], function () {
            require_once __DIR__ . DIRECTORY_SEPARATOR . 'web/core-admin.php';
        });
        Route::group(['middleware' => ['auth', 'role:' . Role::ROOT . '|' . Role::ADMIN . '|' . Role::EDITOR]], function () {
            require_once __DIR__ . DIRECTORY_SEPARATOR . 'web/cms-admin.php';
        });
    });

    Route::group(['as' => 'account.', 'prefix' => 'account'], function () {

        Route::group(['middleware' => ['auth' => 'auth']], function () {
            Route::post('place-order', [OrderController::class, 'placeOrder'])->name('place-order')->middleware(['auth' => 'web']);
            Route::get('make-payment/{order}', [OrderController::class, 'showPaymentForm'])->name('make-payment');
            Route::get('verify-payment/{order}/{processor}', [OrderController::class, 'verifyPayment'])->name('verify-payment')->middleware(['auth' => 'web']);
            Route::get('order-history.html', [OrderController::class, 'showOrderHistory'])->name('order-history');
            Route::get('order-details/{order}', [OrderController::class, 'showDetails'])->name('order-details');
            Route::get('my-wishlist.html', [WishController::class, 'showWishList'])->name('wishlist');
            Route::get('personal-info.html', [ProfileController::class, 'showProfileUpdateForm'])->name('update-profile');
            Route::get('addresses.html', [AddressController::class, 'showAddresses'])->name('addresses');
            Route::get('add-address.html', [AddressController::class, 'showNewAddressForm'])->name('add-address');
            Route::get('edit-address/{address}', [AddressController::class, 'showAddressUpdateForm'])->name('edit-address');
            Route::get('payment-methods.html', [PaymentController::class, 'showPaymentMethods'])->name('payment-methods');
            Route::get('add-payment-method', [PaymentController::class, 'showNewPaymentMethodForm'])->name('add-payment-method');

            Route::post('profile-photo.html', [ProfileController::class, 'setImage'])->name('update-profile-photo');
            Route::post('personal-info.html', [ProfileController::class, 'doProfileUpdate'])->name('update-profile');
            Route::post('password-change.html', [ProfileController::class, 'doPasswordChange'])->name('change-password');
        });
    });

    Route::group(['as' => 'shop.'], function () {
        Route::get('/', [HomeController::class, 'show'])->name('home');

        Route::group(['as' => 'product.'], function () {
            Route::get('products/{category?}', [ProductController::class, 'index'])->name('index')->where('category', '.*');
            Route::get('product/{product}', [ProductController::class, 'view'])->name('view');
            Route::post('product/{product}/submit-review', [ProductController::class, 'review'])->name('review');
        });

        Route::group(['as' => 'cart.', 'prefix' => 'shopping-cart'], function () {
            Route::get('/', [CartController::class, 'view'])->name('view');
            Route::post('add-item', [CartController::class, 'addItem'])->name('add-item');
            Route::post('remove-item', [CartController::class, 'removeItem'])->name('remove-item');
            Route::post('update', [CartController::class, 'updateItems'])->name('update-items');
            Route::post('shipping-options', [CartController::class, 'getShippingOptions'])->name('get-shipping-options');
            Route::get('checkout', [CartController::class, 'checkout'])->name('checkout');
        });

        //Route::post('product/add-to-wishlist', [ShopController::class, 'addToWishList'])->middleware('auth')->name('add-to-wishlist');
    });

    Route::group(['as' => 'support.'], function () {
        Route::get('faqs.html', [SupportController::class, 'showFaqs'])->name('faqs');
        Route::get('contact-us.html', [SupportController::class, 'showContactForm'])->name('contact');
        Route::post('contact-us.html', [SupportController::class, 'processContactForm'])->name('contact');
        Route::get('{page}.html', [SupportController::class, 'showPage'])->name('page');
    });

    Route::group(['as' => 'blog.', 'prefix' => 'blog'], function () {
        Route::get('{post}.html', [BlogController::class, 'view'])->name('post.view');
        Route::get('{category?}', [BlogController::class, 'index'])->name('post.index');
    });

    //Route::get('{redirect}', ['as' => 'redirect', 'uses' => 'RedirectController@']);
});
