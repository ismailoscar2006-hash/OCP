<?php

namespace App\Providers;

use App\Models\Alert;
use App\Models\Measurement;
use App\Models\WeatherData;
use App\Observers\MeasurementObserver;
use App\Observers\WeatherDataObserver;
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
        Measurement::observe(MeasurementObserver::class);
        WeatherData::observe(WeatherDataObserver::class);

        View::composer('layouts.navigation', function ($view): void {
            $view->with(
                'activeAlertsCount',
                Alert::query()->where('status', Alert::STATUS_ACTIVE)->count()
            );
        });
    }
}
