<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InternalTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from_account_id' => 'required|exists:bank_accounts,id|different:to_account_id',
            'to_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'transfer_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'from_account_id.required' => 'Please select the source account.',
            'from_account_id.different' => 'Source and destination accounts cannot be the same.',
            'to_account_id.required' => 'Please select the destination account.',
            'amount.required' => 'Transfer amount is required.',
            'amount.min' => 'Transfer amount must be greater than 0.',
        ];
    }
}
