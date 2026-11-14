<?php
declare(strict_types=1);

use App\Http\Controllers\Admin\Blog\PostController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\Support\FaqController;
use App\Http\Controllers\Admin\Support\PageController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'faq.', 'prefix' => 'faq'], function () {
    Route::get('manage', [FaqController::class, 'manage'])->name('manage');
    Route::post('manage', [FaqController::class, 'doManage'])->name('manage');
    Route::get('create', [FaqController::class, 'create'])->name('create');
    Route::post('create', [FaqController::class, 'doCreate'])->name('create');
    Route::get('{faq}/update', [FaqController::class, 'update'])->name('update');
    Route::post('{faq}/update', [FaqController::class, 'doUpdate'])->name('update');
});

Route::group(['as' => 'page.', 'prefix' => 'page'], function () {
    Route::get('manage', [PageController::class, 'manage'])->name('manage');
    Route::post('manage', [PageController::class, 'doManage'])->name('manage');
    Route::get('create', [PageController::class, 'create'])->name('create');
    Route::post('create', [PageController::class, 'doCreate'])->name('create');
    Route::get('{page}/update', [PageController::class, 'update'])->name('update');
    Route::post('{page}/update', [PageController::class, 'doUpdate'])->name('update');
    Route::post('{page}/image', [PageController::class, 'setImage'])->name('image');
});

Route::group(['as' => 'post.', 'prefix' => 'post'], function () {
    Route::get('manage', [PostController::class, 'manage'])->name('manage');
    Route::post('manage', [PostController::class, 'doManage'])->name('manage');
    Route::get('create', [PostController::class, 'create'])->name('create');
    Route::post('create', [PostController::class, 'doCreate'])->name('create');
    Route::get('{post}/update', [PostController::class, 'update'])->name('update');
    Route::post('{post}/update', [PostController::class, 'doUpdate'])->name('update');
    Route::post('{post}/image', [PostController::class, 'setImage'])->name('image');
});

Route::group(['as' => 'redirect.', 'prefix' => 'redirect'], function () {
    Route::get('manage', [RedirectController::class, 'manage'])->name('manage');
    Route::post('manage', [RedirectController::class, 'doManage'])->name('manage');
    Route::get('create', [RedirectController::class, 'create'])->name('create');
    Route::post('create', [RedirectController::class, 'doCreate'])->name('create');
    Route::get('{redirect}/update', [RedirectController::class, 'update'])->name('update');
    Route::post('{redirect}/update', [RedirectController::class, 'doUpdate'])->name('update');
});
