<?php

namespace App\Http\Requests;

use App\Rules\UploadedImageRule;

// Те же поля, что при создании; фото при изменении необязательно — без него остаётся старое.
class UpdatePlantRequest extends CreatePlantRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['image' => ['nullable', new UploadedImageRule]] + parent::rules();
    }
}
