<?php

namespace App\Models\Concerns;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Главная картинка и картинка меню страницы (спека 040); null — файла нет, Blade берёт картинку по умолчанию
trait HasPageImages
{
    /** @return MorphMany<Image, $this> */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function mainImage(): ?Image
    {
        return $this->flaggedImage('main_image');
    }

    public function menuImage(): ?Image
    {
        return $this->flaggedImage('menu_image');
    }

    private function flaggedImage(string $flag): ?Image
    {
        $image = $this->images->firstWhere($flag, true);

        return $image?->fileExists() ? $image : null;
    }
}
