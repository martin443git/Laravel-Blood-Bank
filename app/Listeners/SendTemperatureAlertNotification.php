<?php

namespace App\Listeners;

use App\Events\TemperatureAlertTriggered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTemperatureAlertNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct()
    {
    }

    public function handle(TemperatureAlertTriggered $event): void
    {
        // Notification logic can be extended here.
    }
}
