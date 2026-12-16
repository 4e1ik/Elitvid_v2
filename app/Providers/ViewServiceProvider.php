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

        // Плитки и подвал: картинка, название и адрес из админки (спека 040)
        view()->composer([
            'includes.elitvid.redesign-directions',
            'components.elitvid.footer',
        ], function ($view) {
            $view->with('menuPages', once(function () {
                $sitePages = app(PageContentRepository::class)->getByPages(config('direction_tiles'));
                $staticPages = app(StaticPageRepository::class)->getBySlugs(config('direction_tiles'));

                return collect($sitePages->all() + $staticPages->all());
            }));
            $view->with('extraStaticPages', once(fn () => app(StaticPageRepository::class)->catalogExtras()));
        });
    }
}
