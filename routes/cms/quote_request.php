<?php

//Manager quote request

use Illuminate\Support\Facades\Route;

Route::middleware([Domains\Admin\Http\Middleware\AuthAdminMiddleware::class, Domains\Admin\Http\Middleware\AccessRouteNameMiddleware::class])
->group(function () {
    Route::prefix('/quote-request')->controller(Domains\QuoteRequest\Http\Controllers\Cms\QuoteRequest\QuoteRequestController::class)
    ->name('quote_request.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/get-quote-request-codes', 'getQuoteRequestCodes')->name('get-quote-request-codes');
        Route::get('/statistics', 'statistics')->name('statistics');
        Route::post('/get-statistics-data', 'getStatisticsData')->name('get-statistics-data');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::post('/assign-inter/{id}', 'assignInter')->name('assign-inter');
        Route::post('/select-inter-quote/{id}', 'selectInterQuote')->name('select-inter-quote');
        Route::post('/request-requote/{id}', 'requestRequote')->name('request-requote');
        Route::post('/request-confirm/{id}', 'requestConfirm')->name('request-confirm');
        Route::post('/confirm-request/{id}', 'confirmRequest')->name('confirm-request');
        Route::post('/inter-confirm-received/{id}', 'interConfirmReceived')->name('inter-confirm-received');
        Route::post('/mark-cannot-quote/{id}', 'markCannotQuote')->name('mark-cannot-quote');
        Route::post('/mark-quoted-to-sale/{id}', 'markQuotedToSale')->name('mark-quoted-to-sale');
        Route::post('/mark-quoted-to-customer/{id}', 'markQuotedToCustomer')->name('mark-quoted-to-customer');
        Route::post('/mark-po-received/{id}', 'markPOReceived')->name('mark-po-received');
        Route::post('/update-inter-details/{id}', 'updateInterDetails')->name('update-inter-details');
        Route::post('/mark-inter-input-price/{id}', 'markInterInputPrice')->name('mark-inter-input-price');
        Route::post('/mark-inter-has-price/{id}', 'markInterHasPrice')->name('mark-inter-has-price');
        Route::post('/update-leader-details/{id}', 'updateLeaderDetails')->name('update-leader-details');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::get('/export', 'export')->name('export');
    });
});