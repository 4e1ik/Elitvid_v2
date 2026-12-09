<?php

namespace App\Repositories;

use App\Models\PageContent;
use Illuminate\Database\Eloquent\Collection;

class PageContentRepository
{
    public function getPageContent(string $page)
    {
        return PageContent::where('page', $page)
            ->with(['images', 'gallery.images'])
            ->first();
    }

    /**
     * Страницы сайта с картинками по ключу `page` (плитки направлений, спека 040)
     *
     * @param  string[]  $pages
     * @return Collection<string, PageContent>
     */
    public function getByPages(array $pages): Collection
    {
        return PageContent::whereIn('page', $pages)->with('images')->get()->keyBy('page');
    }
}
