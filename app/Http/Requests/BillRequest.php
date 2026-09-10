<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bill_no' => 'nullable|string|max:255',
            'party_id' => 'required|exists:parties,id',
            'site_id' => 'required|exists:sites,id',
            'work_category_id' => 'nullable|exists:work_categories,id',
            'total_amount' => 'required|numeric|min:0.01',
            'paid_amount' => 'nullable|numeric|min:0',
            'bill_date' => 'required|date',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'party_id.required' => 'Please select a party (contractor/vendor).',
            'site_id.required' => 'Please select a site.',
            'total_amount.required' => 'Total bill amount is required.',
            'total_amount.min' => 'Total amount must be greater than 0.',
        ];
    }
}
