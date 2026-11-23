<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeldSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'reference' => ['nullable', 'string', 'max:100'],
            'payload' => ['required', 'array'],
            'payload.customer_id' => ['required', 'exists:customers,id'],
            'payload.items' => ['required', 'array', 'min:1'],
            'payload.items.*.product_id' => ['required', 'exists:products,id'],
            'payload.items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'payload.discount_type' => ['nullable', 'in:flat,percent'],
            'payload.discount_value' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
