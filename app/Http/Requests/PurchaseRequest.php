<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->where('is_active', true)],
            'purchase_date' => ['required', 'date', 'before_or_equal:today'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => [
                'required', 'distinct',
                Rule::exists('products', 'id')->where('is_active', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99999'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'reference_no' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * paid_amount cannot exceed the server-computed total — the client's
     * grand total is never trusted (§10, QA-5.7).
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $total = collect($this->items)->sum(
                fn ($i) => (int) $i['quantity'] * (float) $i['unit_cost']
            );

            if ((float) $this->paid_amount > $total + 0.001) {
                $v->errors()->add('paid_amount',
                    'Paid amount cannot exceed the purchase total of '.number_format($total, 2).'.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.*.product_id.distinct' => 'The same product cannot appear twice in one purchase.',
            'items.*.product_id.exists' => 'One of the selected products is invalid or inactive.',
            'items.required' => 'Add at least one item row.',
        ];
    }
}
