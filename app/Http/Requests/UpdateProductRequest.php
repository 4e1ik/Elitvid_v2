<?php

namespace App\Http\Requests;

use App\Rules\UploadedImageRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|filled|min:3|max:100',
            'article' => 'nullable|string|max:50',
            'product_type' => 'nullable|string|in:pot,bench,urn',
            'material' => 'required|filled|min:3|max:100',
            'data' => 'nullable|array',
            'data.*.size' => 'nullable|max:50',
            'data.*.volume' => 'nullable|string|max:6',
            'data.*.weight' => 'nullable|max:50',
            'data.*.price' => 'nullable|max:50',
            'collection' => 'required_unless:product_type,urn',
            'active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:5000',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($this->route('product')?->id),
                'regex:/^[a-z0-9-]+$/',
            ],
            'image' => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    $product = $this->route('product');
                    $productType = $this->input('product_type') ?? ($product ? $product->product_type : null);

                    if (! $productType) {
                        return;
                    }

                    $newImagesCount = is_array($value) ? count(array_filter($value)) : 0;

                    if ($productType === 'bench' && $newImagesCount > 1) {
                        $fail('Для скамейки можно загрузить только одно изображение.');
                    }
                },
            ],
            'image.*' => [
                'nullable',
                new UploadedImageRule,
            ],
        ];
    }

    /**
     * Настройка валидатора для проверки количества изображений
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $product = $this->route('product');
            $productType = $this->input('product_type') ?? ($product ? $product->product_type : null);

            if (! $productType || ! $product) {
                return;
            }

            $newImagesCount = $this->hasFile('image') && is_array($this->file('image'))
                ? count(array_filter($this->file('image')))
                : 0;
            $existingImagesCount = $product->images()->count();
            $totalImagesCount = $existingImagesCount + $newImagesCount;

            if ($productType === 'bench') {
                // Для скамеек - должно быть ровно одно изображение
                // одно новое фото заменяет старое (спека 031), поэтому лишние — только если нового нет
                if ($totalImagesCount === 0) {
                    $validator->errors()->add('image', 'Для скамейки необходимо загрузить одно изображение.');
                } elseif ($newImagesCount === 0 && $existingImagesCount > 1) {
                    $validator->errors()->add('image', 'Для скамейки должно быть только одно изображение. Удалите существующие изображения перед загрузкой нового.');
                }
            } elseif (in_array($productType, ['pot', 'urn'], true)) {
                // Для кашпо и урн - должно быть хотя бы одно изображение
                if ($totalImagesCount === 0) {
                    $validator->errors()->add('image', 'Необходимо загрузить хотя бы одно изображение.');
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Поле "Название товара" обязательно для заполнения.',
            'name.filled' => 'Поле "Название товара" не может быть пустым.',
            'name.min' => 'Название товара должно содержать минимум :min символов.',
            'name.max' => 'Название товара не должно превышать :max символов.',
            'article.max' => 'Артикул не должен превышать :max символов.',
            'material.required' => 'Поле "Материал" обязательно для заполнения.',
            'material.filled' => 'Поле "Материал" не может быть пустым.',
            'material.min' => 'Материал должен содержать минимум :min символов.',
            'material.max' => 'Материал не должен превышать :max символов.',
            'data.array' => 'Варианты должны быть массивом.',
            'data.*.size.max' => 'Размер не должен превышать :max символов.',
            'data.*.volume.max' => 'Литраж не должен превышать :max символов.',
            'data.*.weight.max' => 'Вес не должен превышать :max символов.',
            'data.*.price.max' => 'Цена не должна превышать :max символов.',
            'collection.required_unless' => 'Необходимо выбрать коллекцию.',
            'collection.filled' => 'Поле "Коллекция" не может быть пустым.',
            'active.boolean' => 'Поле "Активность" должно быть логическим значением.',
            'meta_title.max' => 'Meta Title не должен превышать :max символов.',
            'meta_description.max' => 'Meta Description не должен превышать :max символов.',
            'image.*.mimetypes' => 'Изображение должно быть в формате: jpeg, jpg, png или webp.',
            'image.*.max' => 'Размер изображения не должен превышать 10 МБ.',
            'slug.max' => 'Slug не должен превышать :max символов.',
            'slug.unique' => 'Такой slug уже используется. Выберите другой.',
            'slug.regex' => 'Slug может содержать только латинские буквы в нижнем регистре, цифры и дефисы.',
        ];
    }
}
