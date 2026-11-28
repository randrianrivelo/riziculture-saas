<?php

namespace App\Providers;

use App\Events\DonneesExploitationModifiees;
use App\Events\IncidentValidated;
use App\Events\StockCritical;
use App\Listeners\EnvoyerNotificationStockCritique;
use App\Listeners\InvaliderCacheTableauDeBord;
use App\Listeners\JournaliserIncidentValide;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(IncidentValidated::class, JournaliserIncidentValide::class);
        Event::listen(StockCritical::class, EnvoyerNotificationStockCritique::class);
        Event::listen(DonneesExploitationModifiees::class, InvaliderCacheTableauDeBord::class);

        // Empêche le lazy loading en dev (repère les N+1)
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
    }
}