<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
    Gate::define('admin-only', function ($user) {
        return $user->role === 'admin';
    });

    Gate::define('guru-only', function ($user) {
        return $user->role === 'guru';
    });

    Gate::define('siswa-only', function ($user) {
        return $user->role === 'siswa';
    });

}
}