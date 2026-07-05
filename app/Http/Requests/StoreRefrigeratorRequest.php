<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRefrigeratorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'blood_bank_id' => ['required', 'exists:blood_banks,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'temperature_range_min' => ['nullable', 'numeric'],
            'temperature_range_max' => ['nullable', 'numeric'],
            'status' => ['nullable', 'in:healthy,warning,critical'],
        ];
    }
}
