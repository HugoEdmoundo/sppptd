<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Custom redirect after login
        Route::redirect('/', '/login');
        
        // Atau bisa juga pakai macro di RouteServiceProvider
    }
}