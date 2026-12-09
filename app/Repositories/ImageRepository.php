<?php

namespace App\Repositories;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ImageRepository
{
    /**
     * Картинки модели с флагом main_image или menu_image (спека 040)
     *
     * @return EloquentCollection<int, Image>
     */
    public function flaggedOf(Model $model, string $flag): EloquentCollection
    {
        return Image::where('imageable_type', $model->getMorphClass())
            ->where('imageable_id', $model->getKey())
            ->where($flag, true)
            ->get();
    }

    // Главная у товара одна: снимает флаг с остальных картинок того же товара.
    public function clearOtherProductMainImages(Image $image): void
    {
        if ($image->imageable_type !== Product::class || ! $image->main_image) {
            return;
        }

        Image::where('imageable_type', Product::class)
            ->where('imageable_id', $image->imageable_id)
            ->where('id', '!=', $image->id)
            ->update(['main_image' => false]);
    }

    /** @return Collection<int, string> пути всех картинок без повторов (один файл бывает у нескольких записей) */
    public function paths(): Collection
    {
        return Image::query()->whereNotNull('image')->distinct()->orderBy('image')->pluck('image');
    }
}
