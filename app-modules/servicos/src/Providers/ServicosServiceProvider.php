<?php

declare(strict_types=1);

namespace TresPontosTech\Servicos\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ServicosServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'servicos');

        $registrar = Route::middleware('web');

        $domain = config('app.main_domain');

        if (is_string($domain) && $domain !== '') {
            $registrar = $registrar->domain($domain);
        }

        $registrar->group(__DIR__.'/../../routes/domain/web.php');
    }
}
