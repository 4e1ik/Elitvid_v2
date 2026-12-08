<?php

namespace App\Http\Requests;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// Спека 031: у товара нельзя удалить последнее фото — его заменяют загрузкой нового
class DeleteImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Image $image */
            $image = $this->route('image');
            $product = $image->imageable;

            if ($product instanceof Product && $product->images()->count() <= 1) {
                $validator->errors()->add('image', $product->product_type === 'bench'
                    ? 'Нельзя удалить единственное фото товара. Загрузите новое — старое заменится.'
                    : 'Нельзя удалить единственное фото товара. Сначала загрузите другое фото.');
            }
        });
    }
}
