<?php
declare(strict_types=1);

use App\Http\Controllers\Admin\Account\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\Shop\BrandController;
use App\Http\Controllers\Admin\Shop\CategoryController;
use App\Http\Controllers\Admin\Shop\CountryController;
use App\Http\Controllers\Admin\Shop\CourierController;
use App\Http\Controllers\Admin\Shop\OrderController;
use App\Http\Controllers\Admin\Shop\ProductController;
use App\Http\Controllers\Admin\Shop\RegionController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::group(['as' => 'account.', 'prefix' => 'accounts'], function () {
    Route::get('manage', [UserController::class, 'manage'])->name('manage');
    Route::post('manage', [UserController::class, 'doManage'])->name('manage');
    Route::get('{user}/view', [UserController::class, 'view'])->name('view');
    Route::get('create', [UserController::class, 'create'])->name('create');
    Route::post('create', [UserController::class, 'doCreate'])->name('create');
    Route::get('{product}/update', [UserController::class, 'update'])->name('update');
    Route::post('{product}/update', [UserController::class, 'doUpdate'])->name('update');
});

Route::group(['as' => 'order.', 'prefix' => 'order'], function () {
    Route::get('manage', [OrderController::class, 'manage'])->name('manage');
    Route::post('manage', [OrderController::class, 'doManage'])->name('manage');
    Route::get('{order}/view', [OrderController::class, 'view'])->name('view');
    Route::post('{order}/update', [OrderController::class, 'update'])->name('update');
});

Route::group(['as' => 'category.', 'prefix' => 'category'], function () {
    Route::get('manage', [CategoryController::class, 'manage'])->name('manage');
    Route::post('manage', [CategoryController::class, 'doManage'])->name('manage');
    Route::get('create', [CategoryController::class, 'create'])->name('create');
    Route::post('create', [CategoryController::class, 'doCreate'])->name('create');
    Route::get('{category}/update', [CategoryController::class, 'update'])->name('update');
    Route::post('{category}/update', [CategoryController::class, 'doUpdate'])->name('update');
    Route::post('{category}/set-image', [CategoryController::class, 'setImage'])->name('image');
});

Route::group(['as' => 'product.', 'prefix' => 'product'], function () {
    Route::get('manage', [ProductController::class, 'manage'])->name('manage');
    Route::post('manage', [ProductController::class, 'doManage'])->name('manage');
    Route::get('create', [ProductController::class, 'create'])->name('create');
    Route::post('create', [ProductController::class, 'doCreate'])->name('create');
    Route::get('{product}/update', [ProductController::class, 'update'])->name('update');
    Route::post('{product}/update', [ProductController::class, 'doUpdate'])->name('update');
    Route::post('{product}/set-image', [ProductController::class, 'setImage'])->name('image');
    Route::post('{product}/upload-media', [ProductController::class, 'uploadMedia'])->name('media.upload');
    Route::delete('{product}/media/{media}/delete', [ProductController::class, 'deleteMedia'])->name('media.delete');
});

Route::group(['as' => 'brand.', 'prefix' => 'brand'], function () {
    Route::get('manage', [BrandController::class, 'manage'])->name('manage');
    Route::post('manage', [BrandController::class, 'doManage'])->name('manage');
    Route::get('create', [BrandController::class, 'create'])->name('create');
    Route::post('create', [BrandController::class, 'doCreate'])->name('create');
    Route::get('{brand}/update', [BrandController::class, 'update'])->name('update');
    Route::post('{brand}/update', [BrandController::class, 'doUpdate'])->name('update');
    Route::post('{brand}/set-image', [BrandController::class, 'setImage'])->name('image');
});

Route::group(['as' => 'courier.', 'prefix' => 'courier'], function () {
    Route::get('manage', [CourierController::class, 'manage'])->name('manage');
    Route::post('manage', [CourierController::class, 'doManage'])->name('manage');
    Route::get('create', [CourierController::class, 'create'])->name('create');
    Route::post('create', [CourierController::class, 'doCreate'])->name('create');
    Route::get('{courier}/update', [CourierController::class, 'update'])->name('update');
    Route::post('{courier}/update', [CourierController::class, 'doUpdate'])->name('update');
    Route::post('{courier}/set-image', [CourierController::class, 'setImage'])->name('image');

    Route::post('{courier}/create-route', [CourierController::class, 'createRoute'])->name('create-route');
    Route::post('{courier}/delete-route', [CourierController::class, 'deleteRoute'])->name('delete-route');
});

Route::group(['as' => 'country.', 'prefix' => 'country'], function () {
    Route::get('manage', [CountryController::class, 'manage'])->name('manage');
    Route::post('manage', [CountryController::class, 'doManage'])->name('manage');
});

Route::group(['as' => 'region.', 'prefix' => 'region'], function () {
    Route::get('manage', [RegionController::class, 'manage'])->name('manage');
    Route::post('manage', [RegionController::class, 'doManage'])->name('manage');
});

Route::get('settings.html', [SettingController::class, 'view'])->name('setting.view');
Route::post('settings.html', [SettingController::class, 'update'])->name('setting.update');
Route::post('settings/{setting}/image', [SettingController::class, 'setImage'])->name('setting.image');
