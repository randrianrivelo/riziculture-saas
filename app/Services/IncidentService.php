<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Enums\StatutIncident;
use App\Exceptions\IncidentDejaDecideException;
use App\Events\IncidentValidated;
use App\Models\Campagne;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Service métier des incidents.
 *
 * Cycle de vie :
 *   1. declarer() : technicien, statut en_attente
 *   2. decider()  : responsable, valide ou rejete (irréversible)
 *
 * La validation émet IncidentValidated (ShouldDispatchAfterCommit).
 * Le recalcul d'estimation viendra au Sprint 5.
 */
class IncidentService
{
    public function declarer(
        Campagne $campagne,
        User $technicien,
        array $donnees
    ): Incident {
        $incident = DB::transaction(function () use ($campagne, $technicien, $donnees) {
            return Incident::create([
                'campagne_id'   => $campagne->id,
                'declare_par'   => $technicien->id,
                'type'          => $donnees['type'],
                'gravite'       => $donnees['gravite'],
                'description'   => $donnees['description'],
                'date_incident' => $donnees['date_incident'],
                'statut'        => StatutIncident::EnAttente,
            ]);
        });

        AuditService::log(
            'incident_declare',
            'Incident',
            $incident->id,
            ResultatAudit::Succes,
            ['type' => $donnees['type'], 'gravite' => $donnees['gravite']],
            $incident->exploitation_id
        );

        return $incident;
    }

    /**
     * @throws IncidentDejaDecideException
     */
    public function decider(Incident $incident, User $responsable, StatutIncident $decision): Incident
    {
        if ($incident->statut !== StatutIncident::EnAttente) {
            throw new IncidentDejaDecideException();
        }

        if (! in_array($decision, [StatutIncident::Valide, StatutIncident::Rejete], true)) {
            throw new \InvalidArgumentException('Décision invalide.');
        }

        DB::transaction(function () use ($incident, $responsable, $decision) {
            $incident->statut        = $decision;
            $incident->valide_par    = $responsable->id;
            $incident->date_decision = now();
            $incident->save();
        });

        AuditService::log(
            $decision === StatutIncident::Valide ? 'incident_valide' : 'incident_rejete',
            'Incident',
            $incident->id,
            ResultatAudit::Succes,
            ['decision' => $decision->value],
            $incident->exploitation_id
        );

        // Événement APRÈS le commit (ShouldDispatchAfterCommit)
        if ($decision === StatutIncident::Valide) {
            IncidentValidated::dispatch($incident->fresh());
        }

        return $incident;
    }
}