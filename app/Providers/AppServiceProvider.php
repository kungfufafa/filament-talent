<?php

namespace App\Providers;

use App\Models\Employee;
use App\Observers\EmployeeObserver;
use App\Services\Core\CoreSsoProvider;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Employee::observe(EmployeeObserver::class);

        $socialite = $this->app->make(Factory::class);
        $socialite->extend('core', function ($app) use ($socialite) {
            $config = $app['config']['services.core'];
            return $socialite->buildProvider(CoreSsoProvider::class, $config);
        });
    }
}
