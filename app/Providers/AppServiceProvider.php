<?php

namespace App\Providers;

use App\Models\ConferenceSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Conference settings (name, dates, venue...) edited in the back-office,
        // available as $conference in every public view.
        View::composer(['layouts.app', 'partials.*', 'pages.*'], function ($view) {
            $view->with('conference', ConferenceSetting::current());
        });
    }
}
