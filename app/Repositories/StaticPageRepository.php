<?php

namespace App\Repositories;

use App\Models\StaticPage;
use Illuminate\Database\Eloquent\Collection;

class StaticPageRepository
{
    public function getAllStaticPages()
    {
        return StaticPage::where('active', 1)->get();
    }

    /**
     * Статические страницы с картинками по ключу `slug` (плитки направлений, спека 040)
     *
     * @param  string[]  $slugs
     * @return Collection<string, StaticPage>
     */
    public function getBySlugs(array $slugs): Collection
    {
        return StaticPage::whereIn('slug', $slugs)->with('images')->get()->keyBy('slug');
    }
}
