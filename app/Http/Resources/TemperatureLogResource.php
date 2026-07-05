<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TemperatureLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'refrigerator_id' => $this->refrigerator_id,
            'temperature' => $this->temperature,
            'recorded_at' => $this->recorded_at->toIso8601String(),
            'status' => $this->status,
            'is_critical' => $this->is_critical,
            'refrigerator' => new RefrigeratorResource($this->whenLoaded('refrigerator')),
        ];
    }
}
