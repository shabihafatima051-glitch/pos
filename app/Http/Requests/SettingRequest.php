<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'min:2', 'max:50'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'store_phone' => ['nullable', 'regex:/^\d{10,15}$/'],
            'store_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'currency_symbol' => ['required', 'string', 'min:1', 'max:5'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'receipt_footer' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'store_phone.regex' => 'The phone number must be 10–15 digits.',
            'store_name.max' => 'Store name is too long — keep it under 50 characters.',
        ];
    }
}
