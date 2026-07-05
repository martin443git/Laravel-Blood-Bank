<?php

namespace App\Events;

use App\Models\TemperatureLog;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TemperatureAlertTriggered
{
    use Dispatchable, SerializesModels;

    public function __construct(public TemperatureLog $temperatureLog)
    {
    }
}
