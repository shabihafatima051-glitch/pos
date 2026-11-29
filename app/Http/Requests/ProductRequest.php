<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post');

        return [
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'sku' => [
                'required', 'string', 'min:3', 'max:30', 'regex:/^[A-Za-z0-9-]+$/',
                Rule::unique('products')->withoutTrashed()->ignore($this->route('product')),
            ],
            'barcode' => [
                'nullable', 'digits_between:8,20',
                Rule::unique('products')->withoutTrashed()->ignore($this->route('product')),
            ],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'sale_price' => ['required', 'numeric', 'min:0', 'max:999999.99', 'gte:purchase_price'],
            // Stock only enters on create (§8.1) — afterwards it moves
            // exclusively through purchases/sales/adjustments.
            'stock_quantity' => $creating
                ? ['required', 'integer', 'min:0', 'max:999999']
                : ['prohibited'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:99999'],
            'unit' => ['required', Rule::in(Product::UNITS)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function messages(): array
    {
        return [
            'name.max' => 'Product name is too long — keep it under 50 characters (e.g. "Cola 330ml Can").',
            'sale_price.gte' => 'Sale price cannot be below purchase price.',
            'stock_quantity.prohibited' => 'Stock cannot be edited directly — use purchases or stock adjustments.',
        ];
    }
}
