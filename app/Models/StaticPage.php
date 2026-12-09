<?php

namespace App\Models;

use App\Models\Concerns\HasPageImages;
use Illuminate\Database\Eloquent\Model;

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

    public function hasMenuTile(): bool
    {
        return in_array($this->slug, config('direction_tiles'), true);
    }

    /**
     * Связь для обратной совместимости
     */
    public function gallery()
    {
        return $this->morphOne(Gallery::class, 'galleriable');
    }
}
