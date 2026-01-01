<?php

namespace Domains\Customer\Providers;

use Domains\Core\Traits\LoadAndPublishData;
use Illuminate\Support\ServiceProvider;

class CustomerServiceProvider extends ServiceProvider
{
    use LoadAndPublishData;

    protected $repositories = [
        'Domains\Customer\Repositories\Customer\CustomerRepositoryInterface' => 'Domains\Customer\Repositories\Customer\CustomerRepository',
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

