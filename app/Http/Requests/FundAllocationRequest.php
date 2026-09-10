<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FundAllocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'allocations' => 'required|array|min:1',
            'allocations.*.site_id' => 'required|integer|exists:sites,id',
            'allocations.*.party_id' => 'nullable|integer|exists:parties,id',
            'allocations.*.amount' => 'required|numeric|min:0.01',
            'allocations.*.allocation_date' => 'nullable|date',
            'allocations.*.notes' => 'nullable|string|max:500',
            'allocations.*.attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'allocations.required' => 'Please allocate at least one site.',
            'allocations.*.amount.min' => 'Allocation amounts must be positive.',
        ];
    }
}
