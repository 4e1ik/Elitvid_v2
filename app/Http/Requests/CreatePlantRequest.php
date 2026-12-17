<?php

namespace App\Http\Requests;

use App\DTO\PlantData;
use App\Rules\UploadedImageRule;
use Illuminate\Foundation\Http\FormRequest;

class CreatePlantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'article' => ['nullable', 'string', 'max:50'],
            'length' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'width' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'height' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'price' => ['nullable', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'image' => ['required', new UploadedImageRule],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите название растения.',
            'name.max' => 'Название не должно превышать :max символов.',
            'article.max' => 'Артикул не должен превышать :max символов.',
            '*.integer' => 'Размер — целое число сантиметров.',
            '*.min' => 'Размер должен быть не меньше :min см.',
            '*.max' => 'Размер должен быть не больше :max см.',
            'price.max' => 'Цена не должна превышать :max символов.',
            'image.required' => 'Загрузите фото растения.',
        ];
    }

    public function toData(): PlantData
    {
        $data = $this->validated();

        return new PlantData(
            name: $data['name'],
            article: $data['article'] ?? null,
            length: isset($data['length']) ? (int) $data['length'] : null,
            width: isset($data['width']) ? (int) $data['width'] : null,
            height: isset($data['height']) ? (int) $data['height'] : null,
            price: filled($data['price'] ?? null) ? trim($data['price']) : null,
            active: (bool) ($data['active'] ?? false),
            image: $this->file('image'),
        );
    }
}
