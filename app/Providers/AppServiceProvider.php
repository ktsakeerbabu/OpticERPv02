<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $helpersPath = app_path('Support/permissions.php');
        if (file_exists($helpersPath)) {
            require_once $helpersPath;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Keep auth user's branch in session for location_type=one users.
        if (Auth::check() && !session('branch_id')) {
            $user = Auth::user();
            if ($user?->location_type === 'one' && $user->branch_id) {
                session(['branch_id' => $user->branch_id]);
            }
        }
    }
}
