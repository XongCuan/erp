<?php

namespace Domains\PurchaseOrder\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class PurchaseOrderServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\PurchaseOrder\Repositories\PurchaseOrder\PurchaseOrderRepositoryInterface' => 'Domains\PurchaseOrder\Repositories\PurchaseOrder\PurchaseOrderRepository',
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

