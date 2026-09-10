<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MachineryLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'machinery_id' => 'required|exists:machineries,id',
            'site_id' => 'required|exists:sites,id',
            'work_date' => 'required|date',
            'total_hours' => 'required|numeric|min:0.01|max:999.99',
            'rate_at_time' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'machinery_id.required' => 'Please select a machine.',
            'site_id.required' => 'Please select a site.',
            'total_hours.required' => 'Total hours are required.',
            'total_hours.min' => 'Total hours must be greater than 0.',
            'rate_at_time.required' => 'Hourly rate is required.',
        ];
    }
}
