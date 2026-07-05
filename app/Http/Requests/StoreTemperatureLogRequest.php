<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemperatureLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'refrigerator_id' => ['required', 'exists:refrigerators,id'],
            'temperature' => ['required', 'numeric'],
            'recorded_at' => ['required', 'date'],
            'status' => ['nullable', 'in:safe,warning,critical'],
        ];
    }
}
