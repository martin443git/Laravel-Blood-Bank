<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BloodBagResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'bag_number' => $this->bag_number,
            'blood_group' => $this->blood_group,
            'donor_name' => $this->donor_name,
            'collection_date' => $this->collection_date->toDateString(),
            'expiry_date' => $this->expiry_date->toDateString(),
            'quantity_ml' => $this->quantity_ml,
            'status' => $this->status,
            'is_expired' => $this->is_expired,
            'status_label' => $this->status_label,
            'refrigerator' => new RefrigeratorResource($this->whenLoaded('refrigerator')),
        ];
    }
}
