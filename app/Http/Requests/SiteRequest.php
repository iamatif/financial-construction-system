<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'location' => 'nullable|string',
            'total_budget' => 'required|numeric|min:0',
            'status' => 'required|in:active,completed,on-hold,pending,inactive,archeived',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The site name is required.',
            'total_budget.required' => 'The total budget is required.',
            'total_budget.numeric' => 'The total budget must be a number.',
            'total_budget.min' => 'The total budget must be a positive amount.',
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
        ];
    }
}
