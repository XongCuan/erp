<?php

use Illuminate\Support\Facades\Route;

Route::middleware(Domains\Localization\Http\Middleware\SetLocaleMiddleware::class)->group(function() {

    Route::get('/', function () {
        if (auth('admin')->check()) {
            return redirect()->route('cms.dashboard');
        }

        return redirect()->route('cms.login.index');
    })->name('home');

    foreach (glob(__DIR__.'/web/*.php') as $routeFile) {
        require $routeFile;
    }
});