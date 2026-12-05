<?php

namespace App\Providers;

use App\Models\Period;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        // Período académico vigente disponible en el marco de la aplicación.
        View::composer(['partials.topbar', 'partials.sidebar'], function ($view) {
            $view->with('currentPeriod', Period::current());
        });
    }
}
