<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoaderTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'loader_id' => 'required|exists:loaders,id',
            'type' => 'required|in:payment,work',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'ref_no' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'loader_id.required' => 'Please select a loader.',
            'type.required' => 'Please select a transaction type.',
            'amount.required' => 'Amount is required.',
            'amount.min' => 'Amount must be a positive value.',
            'transaction_date.required' => 'Transaction date is required.',
        ];
    }
}