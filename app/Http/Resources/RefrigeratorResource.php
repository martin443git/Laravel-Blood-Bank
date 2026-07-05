<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefrigeratorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'blood_bank' => new BloodBankResource($this->whenLoaded('bloodBank')),
            'temperature_range' => [
                'min' => $this->temperature_range_min,
                'max' => $this->temperature_range_max,
            ],
            'status' => $this->status,
            'latest_temperature' => $this->whenLoaded('latestTemperatureLog', fn () => $this->latestTemperatureLog->temperature),
            'temperature_logs' => TemperatureLogResource::collection($this->whenLoaded('temperatureLogs')),
        ];
    }
}
