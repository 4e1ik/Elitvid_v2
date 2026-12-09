<?php

namespace App\Models;

use App\Models\Concerns\HasPageImages;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory, HasPageImages;

    protected $fillable = [
        'page',
        'title',
        'subtitle',
        'menu_name',
        'meta_title',
        'meta_description',
        'category_description',
    ];

    public function hasMenuTile(): bool
    {
        return in_array($this->page, config('direction_tiles'), true);
    }

    /**
     * Полиморфная связь: PageContent имеет одну Gallery
     */
    public function gallery()
    {
        return $this->morphOne(Gallery::class, 'galleriable');
    }

    /**
     * Маппинг страниц на типы галерей (для обратной совместимости)
     */
    private function getGalleryTypeByPage(): ?string
    {
        $mapping = [
            'main' => 'main_page',
            'pots' => 'pots',
            'benches' => 'benches',
            'decorations' => 'decorative_elements',
            'bollards_and_fencing' => 'bollards',
        ];

        return $mapping[$this->page] ?? null;
    }
}
