<?php

namespace App\Providers;

use App\Events\DonneesExploitationModifiees;
use App\Events\IncidentValidated;
use App\Events\StockCritical;
use App\Listeners\EnvoyerNotificationStockCritique;
use App\Listeners\InvaliderCacheTableauDeBord;
use App\Listeners\JournaliserIncidentValide;
use App\Listeners\RecalculerEstimation;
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
        Event::listen(IncidentValidated::class, RecalculerEstimation::class);
        Event::listen(StockCritical::class, EnvoyerNotificationStockCritique::class);
        Event::listen(DonneesExploitationModifiees::class, InvaliderCacheTableauDeBord::class);

        \Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
    }
}