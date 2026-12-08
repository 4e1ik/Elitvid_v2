<?php

namespace App\Providers;

use App\Models\StaticPage;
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
    }
}
