<?php

namespace App\Http\Requests;

use App\DTO\PageContentData;
use App\Rules\UploadedImageRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageContentRequest extends FormRequest
{
    /**
     * Определяет, авторизован ли пользователь на выполнение этого запроса.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации для обновления контента страницы.
     */
    public function rules(): array
    {
        return [
            // Мета-теги
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',

            // Описание категории
            'category_description' => 'nullable|string',

            // Галерея
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => ['nullable', new UploadedImageRule],

            'gallery_descriptions' => 'nullable|array',
            'gallery_descriptions.*' => 'nullable|string|max:5000',

            // Активность галереи (чекбокс)
            'gallery_active' => 'nullable|boolean',

            // Шапка страницы (спека 040)
            'title' => 'nullable|string|max:5000',
            'subtitle' => 'nullable|string|max:5000',
            'main_image' => ['nullable', new UploadedImageRule],
            'main_image_description' => 'nullable|string|max:5000',

            // Плитка направлений (спека 040); у страницы без плитки поля меню отбрасываются (FR-010)
            'menu_name' => [$noTile = Rule::excludeIf(! $this->route('pageContent')->hasMenuTile()), 'nullable', 'string', 'max:255'],
            'menu_image' => [$noTile, 'nullable', new UploadedImageRule],
            'menu_image_description' => [$noTile, 'nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * Сообщения об ошибках валидации.
     */
    public function messages(): array
    {
        return [
            'meta_title.string' => 'Поле "Заголовок (Title)" должно быть строкой.',
            'meta_title.max' => 'Заголовок (Title) не должен превышать :max символов.',

            'meta_description.string' => 'Поле "Описание (Description)" должно быть строкой.',
            'meta_description.max' => 'Описание (Description) не должно превышать :max символов.',

            'category_description.string' => 'Поле "Описание" должно быть строкой.',

            'gallery_images.array' => 'Галерея должна быть массивом файлов.',
            'gallery_images.*.mimetypes' => 'Изображения в галерее должны быть в формате: jpeg, jpg, png или webp.',
            'gallery_images.*.max' => 'Размер изображения в галерее не должен превышать 10 МБ.',

            'gallery_descriptions.array' => 'Описания изображений должны быть массивом.',
            'gallery_descriptions.*.string' => 'Описание изображения должно быть строкой.',
            'gallery_descriptions.*.max' => 'Описание изображения не должно превышать :max символов.',

            'gallery_active.boolean' => 'Поле "Галерея активна" должно быть логическим значением.',

            'title.max' => 'Заголовок (H1) не должен превышать :max символов.',
            'subtitle.max' => 'Подзаголовок не должен превышать :max символов.',
            'main_image_description.max' => 'Описание главной картинки не должно превышать :max символов.',
            'menu_name.max' => 'Название в меню не должно превышать :max символов.',
            'menu_image_description.max' => 'Описание картинки меню не должно превышать :max символов.',
        ];
    }

    public function toData(): PageContentData
    {
        $data = $this->validated();

        return new PageContentData(
            metaTitle: $data['meta_title'] ?? null,
            metaDescription: $data['meta_description'] ?? null,
            categoryDescription: $data['category_description'] ?? null,
            // чекбокс галереи в форме называется `active`
            galleryActive: $this->boolean('active'),
            galleryImages: $data['gallery_images'] ?? [],
            galleryDescriptions: $data['gallery_descriptions'] ?? [],
            title: $data['title'] ?? null,
            subtitle: $data['subtitle'] ?? null,
            mainImage: $data['main_image'] ?? null,
            mainImageDescription: $data['main_image_description'] ?? null,
            menuName: $data['menu_name'] ?? null,
            menuImage: $data['menu_image'] ?? null,
            menuImageDescription: $data['menu_image_description'] ?? null,
        );
    }
}
