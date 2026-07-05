<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'refrigerator_id' => ['nullable', 'exists:refrigerators,id'],
            'bag_number' => ['required', 'string', 'max:255', 'unique:blood_bags,bag_number'],
            'blood_group' => ['required', 'string', 'max:10'],
            'donor_name' => ['required', 'string', 'max:255'],
            'collection_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date'],
            'quantity_ml' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'in:available,reserved,dispatched,expired'],
        ];
    }
}
