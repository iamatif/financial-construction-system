<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $loader = $this->route('loader');
        $hasTransactions = $loader && $loader->transactions()->exists();
        $openingRule = $hasTransactions ? 'numeric|min:0' : 'required|numeric|min:0';

        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'cnic' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'opening_balance' => $openingRule,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Loader name is required.',
            'opening_balance.required' => 'Opening balance is required.',
            'opening_balance.min' => 'Opening balance cannot be negative.',
        ];
    }
}