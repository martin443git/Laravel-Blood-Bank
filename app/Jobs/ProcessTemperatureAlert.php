<?php

namespace App\Jobs;

use App\Events\TemperatureAlertTriggered;
use App\Models\AlertHistory;
use App\Models\TemperatureLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessTemperatureAlert implements ShouldQueue
{
    use Queueable;

    public function __construct(public TemperatureLog $temperatureLog)
    {
    }

    public function handle(): void
    {
        AlertHistory::create([
            'refrigerator_id' => $this->temperatureLog->refrigerator_id,
            'severity' => 'critical',
            'message' => 'Critical temperature recorded: '.$this->temperatureLog->temperature.'°C',
        ]);

        event(new TemperatureAlertTriggered($this->temperatureLog));
    }
}
