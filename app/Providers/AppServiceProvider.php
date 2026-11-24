<?php

namespace App\Providers;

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
    \Illuminate\Support\Facades\Event::listen(
        \App\Events\IncidentValidated::class,
        \App\Listeners\JournaliserIncidentValide::class
    );

    // Empêche le lazy loading en dev pour repérer les N+1
    \Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
}
}
