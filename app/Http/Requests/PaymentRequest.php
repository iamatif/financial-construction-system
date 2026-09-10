<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_no' => 'nullable|string|max:255',
            'bill_id' => 'nullable|exists:bills,id',
            'party_id' => 'required|exists:parties,id',
            'site_id' => 'required|exists:sites,id',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'ref_no' => 'nullable|string|max:255',
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'party_id.required' => 'Please select a party (contractor/vendor).',
            'site_id.required' => 'Please select a site.',
            'bank_account_id.required' => 'Please select the account money is debited from.',
            'amount.required' => 'Payment amount is required.',
            'amount.min' => 'Payment amount must be greater than 0.',
        ];
    }
}
