<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\PemasanganBaru;
use App\Models\PengaduanWarga;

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
        // Hanya untuk view sidebar admin!
        View::composer('layouts.admin.sidebar', function ($view) {
            $view->with('countPemasanganBaru', PemasanganBaru::where('status', 'pending')->count());
            $view->with('countPengaduanBaru', PengaduanWarga::where('status', 'menunggu')->count());
        });
    }
}
