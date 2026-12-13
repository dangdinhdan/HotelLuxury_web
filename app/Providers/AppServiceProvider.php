<?php

namespace App\Providers;

use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Gate;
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
        // Tích hợp RBAC vào Laravel Gate để dùng được @can, Gate::allows(), middleware can:...
        Gate::before(function ($user, string $ability) {
            if ($user instanceof TaiKhoan) {
                return $user->hasPermission($ability) ? true : null;
            }

            return null;
        });
    }
}
