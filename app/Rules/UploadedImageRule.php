<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Translation\PotentiallyTranslatedString;

class UploadedImageRule implements ValidationRule
{
    /**
     * Единое правило валидации загружаемых изображений (jpeg/png/webp).
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /** @var UploadedFile|null $file */
        $file = $value instanceof UploadedFile ? $value : null;

        if ($file === null) {
            $fail('Файл загружен некорректно.');

            return;
        }

        // PHP отсёк файл по upload_max_filesize (спека 024: 10M, как и проверка ниже).
        if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            $fail('Файл превышает 10 МБ.');

            return;
        }

        if (! $file->isValid()) {
            $fail('Файл невалиден или не был загружен корректно.');

            return;
        }

        $maxSize = 10 * 1024 * 1024; // 10MB
        if ($file->getSize() > $maxSize) {
            $fail('Файл превышает 10 МБ.');

            return;
        }

        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        $mimeType = $file->getMimeType();
        if (! in_array($mimeType, $allowedMimes, true)) {
            $fail('Изображение должно быть в формате: jpeg, png или webp.');

            return;
        }
    }
}
