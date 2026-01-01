<?php

namespace Domains\Debt\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class DebtServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\Debt\Repositories\Debt\DebtRepositoryInterface' => 'Domains\Debt\Repositories\Debt\DebtRepository',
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

