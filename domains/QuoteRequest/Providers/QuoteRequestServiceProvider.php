<?php

namespace Domains\QuoteRequest\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class QuoteRequestServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\QuoteRequest\Repositories\QuoteRequest\QuoteRequestRepositoryInterface' => 'Domains\QuoteRequest\Repositories\QuoteRequest\QuoteRequestRepository',
    ];

    /**
     * Register services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->autoload();

        foreach ($this->repositories as $interface => $implement) {
            $this->app->singleton($interface, $implement);
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}

