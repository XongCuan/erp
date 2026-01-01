<?php

//Manager debt

use Illuminate\Support\Facades\Route;

Route::middleware([Domains\Admin\Http\Middleware\AuthAdminMiddleware::class, Domains\Admin\Http\Middleware\AccessRouteNameMiddleware::class])
->group(function () {
    Route::prefix('/debt')->controller(Domains\Debt\Http\Controllers\Cms\Debt\DebtController::class)
    ->name('debt.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::post('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::get('/get-purchase-order-details', 'getPurchaseOrderDetails')->name('get-purchase-order-details');
        Route::post('/{id}/add-payment', 'addPayment')->name('add-payment');
        Route::post('/{id}/complete', 'complete')->name('complete');
        Route::get('/export', 'export')->name('export');
    });
});

