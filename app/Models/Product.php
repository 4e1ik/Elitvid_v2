<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'article',
        'slug',
        'product_type',
        'active',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // мета из админки, а если пусто — текст по названию: «Урна MONRO из полистоуна — Elitvid» (спека 036)
    public function seoTitle(string $kind): string
    {
        return filled($this->meta_title) ? $this->meta_title : "$kind {$this->name} из полистоуна — Elitvid";
    }

    public function seoDescription(string $kind): string
    {
        return filled($this->meta_description)
            ? $this->meta_description
            : "$kind {$this->name} из полистоуна от производителя Elitvid. Размеры, фактуры и цвета — на странице товара.";
    }

    public function bench()
    {
        return $this->hasOne(Bench::class, 'product_id', 'id');
    }

    public function pot()
    {
        return $this->hasOne(Pot::class, 'product_id', 'id');
    }

    public function urn()
    {
        return $this->hasOne(Urn::class, 'product_id', 'id');
    }

    /**
     * @return HasOne<Plant, $this>
     */
    public function plant(): HasOne
    {
        return $this->hasOne(Plant::class, 'product_id', 'id');
    }

    /**
     * @return HasOne<Flower, $this>
     */
    public function flower(): HasOne
    {
        return $this->hasOne(Flower::class, 'product_id', 'id');
    }

    /**
     * @return MorphMany<Image, $this>
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    // Отмеченная главной, иначе загруженная первой.
    public function mainImage(): ?Image
    {
        return $this->images->firstWhere('main_image', true) ?? $this->images->sortBy('id')->first();
    }

    // Адрес главного фото; фото нет или файл пропал — заглушка (спека 031)
    public function mainImageUrl(): string
    {
        return $this->mainImage()?->url() ?? asset(Image::PLACEHOLDER);
    }

    /** @return array{0: int, 1: int} ширина и высота главного фото или заглушки (спека 032) */
    public function mainImageSize(): array
    {
        return $this->mainImage()?->size() ?? Image::PLACEHOLDER_SIZE;
    }
}
