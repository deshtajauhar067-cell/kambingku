<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;   // ← WAJIB tambahkan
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
        // ===== DEFINISI GATE UNTUK ADMIN & SELLER =====
        Gate::define('manage-products', function ($user) {
            return in_array($user->role, ['admin', 'seller']);
        });
    }
}
