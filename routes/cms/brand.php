<?php

//Manager brand

use Illuminate\Support\Facades\Route;

Route::middleware([Domains\Admin\Http\Middleware\AuthAdminMiddleware::class, Domains\Admin\Http\Middleware\AccessRouteNameMiddleware::class])
->group(function () {
    Route::prefix('/brand')->controller(Domains\Brand\Http\Controllers\Cms\Brand\BrandController::class)
    ->name('brand.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::get('/get-list', 'getList')->name('get-list');
        Route::get('/{id}/get-inters', 'getInters')->name('get-inters');
    });
});

