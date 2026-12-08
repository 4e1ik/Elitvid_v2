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

    public function imageable()
    {
        return $this->morphTo();
    }

    public function fileExists(): bool
    {
        return filled($this->image) && Storage::disk('public')->exists(str_replace('public/', '', $this->image));
    }

    // Адрес фото на сайте; файла на сервере нет — заглушка
    public function url(): string
    {
        return $this->fileExists() ? asset('storage/'.str_replace('public/', '', $this->image)) : asset(self::PLACEHOLDER);
    }
}
