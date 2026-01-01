<?php

namespace Domains\Unit\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class UnitServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\Unit\Repositories\Unit\UnitRepositoryInterface' => 'Domains\Unit\Repositories\Unit\UnitRepository',
    ];

    /**
     * Register services.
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
     */
    public function boot(): void
    {
        //
    }
}


