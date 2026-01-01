<?php

namespace App\Core\Http\Middleware;

use App\Core\Services\CurrencyService;
use App\Core\Services\LanguageService;
use Closure;
use Illuminate\Support\Facades\App;

class SetLocaleMiddleware
{
    public function handle($request, Closure $next)
    {
        LanguageService::applyLanguage();

        return $next($request);
    }
}
