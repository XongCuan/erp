<?php

namespace Domains\Brand\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class BrandServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\Brand\Repositories\Brand\BrandRepositoryInterface' => 'Domains\Brand\Repositories\Brand\BrandRepository',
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

