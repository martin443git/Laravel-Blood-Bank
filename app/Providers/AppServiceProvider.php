<?php

namespace App\Providers;

use App\Events\CriticalTemperatureDetected;
use App\Listeners\SendCriticalAlert;
use App\Models\TemperatureLog;
use App\Observers\TemperatureLogObserver;
use Illuminate\Support\Facades\Event;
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
        TemperatureLog::observe(TemperatureLogObserver::class);
        Event::listen(CriticalTemperatureDetected::class, SendCriticalAlert::class);
    }
}
