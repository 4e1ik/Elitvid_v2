<?php

namespace App\Repositories\Admin;

use App\Models\PageContent;

class PageContentRepository
{
    public function getAllPages()
    {
        // порядок как в config/pages.php, неизвестные ключи — в конце (спека 040)
        $order = array_flip(array_keys(config('pages', [])));

        return PageContent::with('gallery')->get()
            ->sortBy(fn (PageContent $page) => $order[$page->page] ?? PHP_INT_MAX)
            ->values();

    }

    public function getPageContentById($id)
    {
        return PageContent::where('id', $id)->with('gallery.images')->first();
    }
}
