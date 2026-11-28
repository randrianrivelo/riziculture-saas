<?php

namespace App\Listeners;

use App\Events\DonneesExploitationModifiees;
use Illuminate\Support\Facades\Cache;

class InvaliderCacheTableauDeBord
{
    public function handle(DonneesExploitationModifiees $event): void
    {
        Cache::forget('tableau_bord_' . $event->exploitationId);
    }
}