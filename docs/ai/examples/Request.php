<?php

/*
 * ЭТАЛОН СЛОЯ: Request (Form Request). Правила — docs/ai/layers.md.
 * Из SevTech: один класс на одно действие (Create…/Update…Request); rules() — все правила входа,
 * unique/exists здесь, а не в сервисе; messages() — понятные тексты; DTO собирается из validated(),
 * чтобы в него попали только проверенные данные.
 * Отличия Elitvid: метод называется toData() (как PlaceOrderRequest); authorize() — true,
 * потому что доступ по ролям задаёт middleware маршрута.
 */

namespace App\Http\Requests;

use App\DTO\CreateEntityData;
use Illuminate\Foundation\Http\FormRequest;

class CreateEntityRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'regex:/^[a-z0-9-]+$/', 'unique:entities,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.regex' => 'Адрес может содержать только латиницу в нижнем регистре, цифры и дефис.',
        ];
    }

    public function toData(): CreateEntityData
    {
        $data = $this->validated();

        return new CreateEntityData(
            title: $data['title'],
            slug: $data['slug'],
            description: $data['description'] ?? null,
            isActive: (bool) ($data['is_active'] ?? false),
        );
    }
}
