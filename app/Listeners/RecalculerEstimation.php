<?php

namespace App\Listeners;

use App\Events\IncidentValidated;
use App\Services\EstimationService;

class RecalculerEstimation
{
    public function __construct(private EstimationService $estimations)
    {
    }

    public function handle(IncidentValidated $event): void
    {
        \Log::warning('Recalcul Estimation listener', [
            'incident_id' => $event->incident->id,
            'predictions_before' => \App\Models\Prediction::count(),
        ]);

        $campagne = $event->incident->campagne;

        if (! $campagne) {
            return;
        }

        // Le listener peut être appelé dans un contexte sans utilisateur connecté
        // (queue, test, commande artisan). On force le contexte d'exploitation.
        $this->estimations->estimer($campagne);

        \Log::warning('Recalcul Estimation listener fini', [
            'predictions_after' => \App\Models\Prediction::count(),
        ]);
    }
}