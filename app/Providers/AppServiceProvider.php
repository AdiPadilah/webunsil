<?php

namespace App\Providers;

use App\Models\Dosen;
use App\Models\SiteSetting;
use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Filesystem\ServeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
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
        if (! ($this->app instanceof CachesRoutes && $this->app->routesAreCached())) {
            $app = $this->app;
            $app->booted(function () use ($app): void {
                Route::get('/storage/{path}', function (Request $request, string $path) use ($app) {
                    if ($request->has('signature')) {
                        return (new ServeFile(
                            'local',
                            config('filesystems.disks.local', []),
                            $app->isProduction()
                        ))($request, $path);
                    }

                    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
                    if ($cleanPath === '' || str_contains($cleanPath, '..')) {
                        abort(404);
                    }

                    if (Storage::disk('public')->exists($cleanPath)) {
                        return response()->file(Storage::disk('public')->path($cleanPath));
                    }

                    $fallback = Dosen::committedPublicImagePath($cleanPath);
                    if ($fallback !== null && is_file(public_path($fallback))) {
                        return response()->file(public_path($fallback));
                    }

                    abort(404);
                })->where('path', '.*')->name('storage.local');
            });
        }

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
