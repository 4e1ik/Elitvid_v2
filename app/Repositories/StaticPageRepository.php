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
     * Плитки направлений. Ключ — tile_key, он не меняется при смене slug.
     *
     * @param  string[]  $slugs
     * @return Collection<string, StaticPage>
     */
    public function getBySlugs(array $slugs): Collection
    {
        return StaticPage::query()
            ->where(function ($query) use ($slugs) {
                $query->whereIn('tile_key', $slugs)->orWhereIn('slug', $slugs);
            })
            ->with('images')
            ->get()
            ->keyBy(fn (StaticPage $page) => $page->tile_key ?: $page->slug);
    }

    /**
     * Активные страницы из админки, которых нет среди трёх встроенных плиток и политик.
     *
     * @return Collection<int, StaticPage>
     */
    public function catalogExtras(): Collection
    {
        $known = ['kamennye-rotondy-kolonny', 'kamennye-navesy-i-parklety', 'stolby-i-nakryvki-iz-kamnya'];

        return StaticPage::query()
            ->where('active', 1)
            ->whereNotIn('slug', array_values(config('legal')))
            ->whereNotIn('slug', $known)
            ->where(function ($query) use ($known) {
                $query->whereNull('tile_key')->orWhereNotIn('tile_key', $known);
            })
            ->with('images')
            ->orderBy('id')
            ->get();
    }
}
