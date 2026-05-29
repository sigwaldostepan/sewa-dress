<?php

namespace App\Providers;

use App\Models\Dress;
use App\Observers\DressObserver;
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
        Dress::observe(DressObserver::class);
    }
}