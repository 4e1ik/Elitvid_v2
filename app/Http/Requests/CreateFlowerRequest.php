<?php

namespace App\Http\Requests;

use App\DTO\FlowerData;
use App\Rules\UploadedImageRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateFlowerRequest extends FormRequest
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
            'size' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'string', 'max:100'],
            'article' => ['nullable', 'string', 'max:50'],
            'active' => ['nullable', 'boolean'],
            'image' => ['required', new UploadedImageRule],
            'flower_group_id' => ['required', 'integer', 'exists:flower_groups,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите название цветка.',
            'name.max' => 'Название не должно превышать :max символов.',
            'size.max' => 'Размер не должен превышать :max символов.',
            'price.max' => 'Цена не должна превышать :max символов.',
            'article.max' => 'Артикул не должен превышать :max символов.',
            'image.required' => 'Загрузите фото цветка.',
            'flower_group_id.required' => 'Выберите группу.',
            'flower_group_id.exists' => 'Выберите группу из списка.',
        ];
    }

    public function toData(): FlowerData
    {
        $data = $this->validated();

        return new FlowerData(
            name: $data['name'],
            article: $data['article'] ?? null,
            size: $data['size'] ?? null,
            price: filled($data['price'] ?? null) ? trim($data['price']) : null,
            active: (bool) ($data['active'] ?? false),
            image: $this->file('image'),
            groupId: (int) $data['flower_group_id'],
        );
    }
}
