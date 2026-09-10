<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyFundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'amount' => 'required|numeric|min:0.01',
            'received_date' => 'required|date',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'payment_method' => 'required|string|max:100',
            'ref_no' => $this->isMethod('POST')
                ? 'required|string|max:255|unique:company_funds,ref_no'
                : 'required|string|max:255|unique:company_funds,ref_no,'.($this->route('fund')?->id ?? $this->route('company_fund')?->id),
            'notes' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'The fund amount is required.',
            'amount.min' => 'The fund amount must be a positive value.',
            'bank_account_id.required' => 'Please select a bank or cash account.',
            'ref_no.unique' => 'This reference number has already been used.',
            'attachment.mimes' => 'Attachment must be an image (jpg, png, webp) or pdf.',
            'attachment.max' => 'Attachment must not exceed 5MB.',
        ];
    }
}
