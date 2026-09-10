<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\PartiesType;

class PartyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $types = implode(',', array_column(PartiesType::cases(), 'value'));

        // When editing a party that already has bills/payments, opening_balance is
        // locked (disabled in the form) and must not be required.
        $party = $this->route('party');
        $hasTransactions = $party && ($party->bills()->exists() || $party->payments()->exists());
        $openingRule = $hasTransactions ? 'numeric|min:0' : 'required|numeric|min:0';

        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . $types,
            'phone' => 'required|string|max:30',
            'cnic' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'opening_balance' => $openingRule,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Party name is required.',
            'type.required' => 'Please select a party type.',
            'phone.required' => 'Phone number is required.',
            'opening_balance.required' => 'Opening balance is required.',
            'opening_balance.min' => 'Opening balance cannot be negative.',
        ];
    }
}
