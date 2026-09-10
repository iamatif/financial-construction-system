<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MachineryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'vechile_no' => 'required|string|max:255',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Machine name is required.',
            'owner_name.required' => 'Owner name is required.',
            'vechile_no.required' => 'Vehicle number is required.',
            'hourly_rate.required' => 'Hourly rate is required.',
            'hourly_rate.min' => 'Hourly rate cannot be negative.',
        ];
    }
}
