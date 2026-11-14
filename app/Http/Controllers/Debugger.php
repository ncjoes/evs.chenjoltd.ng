<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

class Debugger extends Controller
{
    public static function routes()
    {
        if (config('app.debug')) {
            Route::group(['as' => 'debug.', 'prefix' => 'debug'], function () {

                Route::get('routes', [self::class, 'showRoutes'])->name('routes');

                Route::get('phpinfo', [self::class, 'phpInfo'])->name('phpinfo');
            });
        }
    }

    public static function showRoutes()
    {
        $data['routes'] = Route::getRoutes();

        return view('debug.routes', $data);
    }

    public static function phpInfo()
    {
        phpinfo();
    }
}
