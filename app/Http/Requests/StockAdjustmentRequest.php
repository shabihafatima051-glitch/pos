<?php

namespace App\Http\Requests;

use App\Models\StockAdjustment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', Rule::exists('products', 'id')],
            'type' => ['required', Rule::in([StockAdjustment::TYPE_ADD, StockAdjustment::TYPE_SUBTRACT])],
            'quantity' => ['required', 'integer', 'min:1', 'max:999999'],
            'reason' => ['required', 'string', 'min:3', 'max:255'],
        ];
    }
}
