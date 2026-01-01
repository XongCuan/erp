<?php

//Manager purchase order

use Illuminate\Support\Facades\Route;

Route::middleware([Domains\Admin\Http\Middleware\AuthAdminMiddleware::class, Domains\Admin\Http\Middleware\AccessRouteNameMiddleware::class])
->group(function () {
    Route::prefix('/purchase-order')->controller(Domains\PurchaseOrder\Http\Controllers\Cms\PurchaseOrder\PurchaseOrderController::class)
    ->name('purchase_order.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/get-purchase-order-numbers', 'getPurchaseOrderNumbers')->name('get-purchase-order-numbers');
        Route::get('/statistics', 'statistics')->name('statistics');
        Route::post('/get-statistics-data', 'getStatisticsData')->name('get-statistics-data');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::post('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::get('/get-quote-requests', 'getQuoteRequests')->name('get-quote-requests');
        Route::get('/get-quote-request-details', 'getQuoteRequestDetails')->name('get-quote-request-details');
        // Workflow actions
        Route::post('/{id}/place-order', 'confirmOrder')->name('place-order');
        Route::post('/{id}/sale-confirm-order', 'saleConfirmOrder')->name('sale-confirm-order');
        Route::post('/{id}/leader-approve', 'leaderApprove')->name('leader-approve');
        Route::post('/{id}/leader-reject', 'leaderReject')->name('leader-reject');
        Route::post('/{id}/admin-approve', 'adminApprove')->name('admin-approve');
        Route::post('/{id}/accountant-approve', 'accountantApprove')->name('accountant-approve');
        Route::post('/{id}/inter-save', 'interSave')->name('inter-save');
        Route::post('/{id}/inter-confirm', 'interConfirm')->name('inter-confirm');
        Route::post('/{id}/inter-stock', 'interStock')->name('inter-stock');
        Route::post('/{id}/save-total-com-amount', 'saveTotalComAmount')->name('save-total-com-amount');
        Route::post('/{id}/sale-request-invoice', 'saleRequestInvoice')->name('sale-request-invoice');
        Route::get('/{id}/create-debt', 'createDebt')->name('create-debt');
        Route::post('/{id}/mark-completed', 'markCompleted')->name('mark-completed');
        Route::get('/export', 'export')->name('export');
    });
});

