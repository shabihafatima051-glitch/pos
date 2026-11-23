<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => [
                'required', 'distinct',
                Rule::exists('products', 'id')->where('is_active', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            // unit_price intentionally NOT accepted — recomputed from DB (§12.3).
            'discount_type' => ['nullable', Rule::in([Sale::DISCOUNT_FLAT, Sale::DISCOUNT_PERCENT])],
            'discount_value' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'payment_method' => ['required', Rule::in(Sale::PAYMENT_METHODS)],
            'amount_tendered' => ['required_if:payment_method,cash', 'nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Cross-field rules against server-computed totals (§12.3/12.4):
     * discount bounds, tendered >= grand total, per-line stock, non-zero total.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $products = Product::whereIn('id', collect($this->items)->pluck('product_id'))
                ->get()->keyBy('id');

            $subtotal = 0;
            foreach ($this->items as $i => $item) {
                $product = $products->get((int) $item['product_id']);
                if (! $product) {
                    continue; // exists rule already flags it
                }
                if ($product->stock_quantity < 1) {
                    $v->errors()->add("items.$i.product_id", "\"{$product->name}\" is out of stock.");

                    continue;
                }
                if ($item['quantity'] > $product->stock_quantity) {
                    $v->errors()->add("items.$i.quantity",
                        "\"{$product->name}\" only has {$product->stock_quantity} in stock.");
                }
                $subtotal += $item['quantity'] * (float) $product->sale_price;
            }

            $discount = 0;
            if ($this->discount_type && $this->discount_value !== null) {
                if ($this->discount_type === Sale::DISCOUNT_PERCENT) {
                    if ($this->discount_value > 100) {
                        $v->errors()->add('discount_value', 'Percentage discount cannot exceed 100.');
                    }
                    $discount = round($subtotal * $this->discount_value / 100, 2);
                } else {
                    if ($this->discount_value > $subtotal) {
                        $v->errors()->add('discount_value', 'Flat discount cannot exceed the subtotal.');
                    }
                    $discount = (float) $this->discount_value;
                }
            }

            $taxRate = (float) Setting::current()->tax_rate;
            $tax = round(($subtotal - $discount) * $taxRate / 100, 2);
            $grand = round($subtotal - $discount + $tax, 2);

            if ($grand <= 0) {
                $v->errors()->add('items', 'Sale total must be greater than zero.');
            }

            if ($this->payment_method === Sale::PAYMENT_CASH
                && (float) $this->amount_tendered < $grand - 0.001) {
                $v->errors()->add('amount_tendered',
                    'Amount tendered cannot be less than the total of '.number_format($grand, 2).'.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.*.product_id.distinct' => 'The same product cannot appear twice in one sale — merge the quantities.',
            'items.required' => 'The cart is empty.',
            'amount_tendered.required_if' => 'Enter the amount tendered for cash payments.',
        ];
    }
}
