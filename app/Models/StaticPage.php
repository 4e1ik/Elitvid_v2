<?php

namespace App\Models;

use App\Models\Concerns\HasPageImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class StaticPage extends Model
{
    use HasPageImages;

    protected $table = 'static_pages';

    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'menu_name',
        'content',
        'meta_title',
        'meta_description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function catalogLabel(): string
    {
        $label = $this->menu_name ?: strip_tags((string) $this->title);

        return trim(preg_replace('/\s+/u', ' ', $label) ?? '');
    }

    public function hasMenuTile(): bool
    {
        $tiles = config('direction_tiles');

        return in_array($this->tile_key, $tiles, true) || in_array($this->slug, $tiles, true);
    }

    /**
     * Адрес плитки: текущий slug страницы, а если записи нет — прежний ключ.
     */
    public static function tileUrl(string $key, iterable $pages): string
    {
        $page = $pages instanceof Collection ? $pages->get($key) : null;
        $slug = $page instanceof self && $page->slug !== '' && $page->slug !== null ? $page->slug : $key;

        return route('static_page', ['slug' => $slug]);
    }

    /**
     * Связь для обратной совместимости
     */
    public function gallery()
    {
        return $this->morphOne(Gallery::class, 'galleriable');
    }
}
