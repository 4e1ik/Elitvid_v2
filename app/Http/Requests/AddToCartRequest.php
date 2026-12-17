<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(function ($query) {
                    $query->where('active', 1)
                        ->whereIn('product_type', ['bench', 'pot', 'urn', 'plant', 'flower'])
                        ->whereNull('deleted_at');
                }),
            ],
            'size' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists' => 'Этот товар нельзя добавить в корзину.',
        ];
    }
}
