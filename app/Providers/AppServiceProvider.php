<?php

namespace App\Providers;

use App\Models\SiteSetting;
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
        View::composer([
            'layouts.app',
            'pages.home',
            'pages.tentang-kami',
            'pages.layanan',
            'pages.layanan-login',
            'pages.himpunan-mahasiswa',
            'pages.ikatan-alumni',
            'pages.mahasiswa-alumni',
            'berita.*',
        ], function ($view): void {
            $view->with('siteSetting', SiteSetting::current());
        });
    }
}
