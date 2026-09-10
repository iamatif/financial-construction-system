<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtherExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => 'required|exists:sites,id',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'category' => 'required|string|max:191',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png,pdf,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'site_id.required' => 'Please select a site.',
            'bank_account_id.required' => 'Please select the source (bank/cash) account.',
            'category.required' => 'Expense category is required.',
            'amount.required' => 'Expense amount is required.',
            'amount.min' => 'Amount must be greater than 0.',
            'expense_date.required' => 'Expense date is required.',
            'attachment.max' => 'Receipt attachment must be under 5MB.',
        ];
    }
}
