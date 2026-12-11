<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ServicesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'services');
        Blade::componentNamespace('TresPontosTech\\Services\\View\\Components', 'services');

        $routes = Route::middleware('web');

        // Served only on the main domain; with no domain configured (local, tests) it answers on any host.
        $domain = config('app.main_domain');

        if (is_string($domain) && $domain !== '') {
            $routes->domain($domain);
        }

        $routes->group(__DIR__.'/../../routes/domain/web.php');
    }
}
