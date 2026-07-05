<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BloodBankResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'contact_person' => $this->contact_person,
            'contact_number' => $this->contact_number,
            'status' => $this->status,
            'refrigerators' => RefrigeratorResource::collection($this->whenLoaded('refrigerators')),
            'users' => $this->whenLoaded('users'),
        ];
    }
}
