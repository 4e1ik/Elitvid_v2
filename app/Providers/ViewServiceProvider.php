<?php

namespace App\Providers;

use App\Models\StaticPage;
use App\Repositories\PageContentRepository;
use App\Repositories\StaticPageRepository;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        view()->composer('layouts.elitvid.elitvid', function ($view) {
            $data = $view->getData();
            $view->with([
                'static_pages' => $data['static_pages'] ?? StaticPage::where('active', 1)->get(),
            ]);
        });

        // Плитки направлений: картинка меню и название в меню из админки (спека 040)
        view()->composer('includes.elitvid.redesign-directions', function ($view) {
            $sitePages = app(PageContentRepository::class)
                ->getByPages(['flowerbeds', 'pots', 'flowers', 'plants', 'benches', 'urns']);
            $staticPages = app(StaticPageRepository::class)
                ->getBySlugs(['kamennye-rotondy-kolonny', 'kamennye-navesy-i-parklety', 'stolby-i-nakryvki-iz-kamnya']);
            $view->with('menuPages', collect($sitePages->all() + $staticPages->all()));
        });
    }
}
