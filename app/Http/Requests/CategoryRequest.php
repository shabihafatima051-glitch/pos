<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * Case-insensitive uniqueness — the DB unique index alone is
     * case-sensitive on SQLite, so enforce it at the app level too.
     */
    public function messages(): array
    {
        return ['name.max' => 'Category name is too long — keep it under 50 characters.'];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $exists = Category::withTrashed()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower((string) $this->name)])
                ->when($this->route('category'), fn ($q, $c) => $q->where('id', '!=', $c->id))
                ->exists();

            if ($exists) {
                $v->errors()->add('name', 'A category with this name already exists.');
            }
        });
    }
}
