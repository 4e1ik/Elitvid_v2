<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    protected $table = 'images';

    protected $fillable = [
        'imageable_id',
        'imageable_type',
        'image',
        'description_image',
        'color',
        'texture',
        'main_image',
        'menu_image',
    ];

    // Заглушка вместо фото, которого нет (спека 031)
    public const PLACEHOLDER = '/elitvid_assets/redesign/images/no-photo.webp';

    public const PLACEHOLDER_SIZE = [800, 600];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function fileExists(): bool
    {
        return filled($this->image) && Storage::disk('public')->exists(str_replace('public/', '', $this->image));
    }

    // Адрес фото на сайте; файла на сервере нет — заглушка.
    // nginx держит /storage 97 дней, а путь при замене файла тот же, поэтому в адресе дата файла.
    public function url(): string
    {
        if (! $this->fileExists()) {
            return asset(self::PLACEHOLDER);
        }

        $path = str_replace('public/', '', $this->image);

        return asset('storage/'.$path).'?v='.Storage::disk('public')->lastModified($path);
    }

    /**
     * Ширина и высота файла для width/height (спека 032); файла нет или он не картинка — размер заглушки.
     *
     * @return array{0: int, 1: int}
     */
    public function size(): array
    {
        $size = $this->fileExists() ? @getimagesize(Storage::disk('public')->path(str_replace('public/', '', $this->image))) : false;

        return $size ? [$size[0], $size[1]] : self::PLACEHOLDER_SIZE;
    }
}
