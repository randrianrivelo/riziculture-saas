<?php

namespace App\Listeners;

use App\Enums\ResultatAudit;
use App\Events\IncidentValidated;
use App\Services\AuditService;

class JournaliserIncidentValide
{
    public function handle(IncidentValidated $event): void
    {
        AuditService::log(
            'incident_valide_evenement',
            'Incident',
            $event->incident->id,
            ResultatAudit::Succes,
            ['gravite' => $event->incident->gravite],
            $event->incident->exploitation_id
        );
    }
}