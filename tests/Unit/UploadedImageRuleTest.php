<?php

namespace Tests\Unit;

use App\Rules\UploadedImageRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

// Спека 024: файл, который PHP отсёк по размеру, — понятное сообщение, а не «Файл невалиден».
class UploadedImageRuleTest extends TestCase
{
    private function errors(UploadedFile $file): array
    {
        return Validator::make(['image' => $file], ['image' => [new UploadedImageRule]])->errors()->get('image');
    }

    public function test_file_cut_by_php_size_limit_says_10_mb(): void
    {
        foreach ([UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE] as $error) {
            $file = new UploadedFile(__FILE__, 'big.png', 'image/png', $error, true);
            $this->assertSame(['Файл превышает 10 МБ.'], $this->errors($file));
        }
    }

    // С required Laravel отклоняет такой файл своим правилом uploaded раньше нашего — текст тоже про 10 МБ.
    public function test_required_field_cut_by_php_size_limit_mentions_10_mb(): void
    {
        $file = new UploadedFile(__FILE__, 'big.png', 'image/png', UPLOAD_ERR_INI_SIZE, true);
        $errors = Validator::make(['image' => $file], ['image' => ['required', new UploadedImageRule]])->errors()->get('image');
        $this->assertCount(1, $errors);
        $this->assertStringContainsString('больше 10 МБ', $errors[0]);
    }

    public function test_other_upload_error_stays_invalid(): void
    {
        $file = new UploadedFile(__FILE__, 'part.png', 'image/png', UPLOAD_ERR_PARTIAL, true);
        $this->assertSame(['Файл невалиден или не был загружен корректно.'], $this->errors($file));
    }

    public function test_png_3_mb_passes(): void
    {
        $this->assertSame([], $this->errors(UploadedFile::fake()->image('archive.png')->size(3 * 1024)));
    }

    public function test_file_over_10_mb_rejected(): void
    {
        $this->assertSame(['Файл превышает 10 МБ.'], $this->errors(UploadedFile::fake()->image('huge.png')->size(10 * 1024 + 1)));
    }
}
