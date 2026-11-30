<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Models\Campagne;
use App\Models\Incident;
use App\Models\Irrigation;
use App\Models\Prediction;
use App\Models\Recolte;
use Illuminate\Support\Facades\DB;

/**
 * Modèle d'estimation du rendement.
 *
 * 8 variables :
 *   1. rendement_reference (variété)
 *   2. cycle_jours (variété)
 *   3. superficie_ha (parcelle)
 *   4. budget_eau_m3 (campagne)
 *   5. eau_utilisee (somme irrigations)
 *   6. total_recolte_kg (somme récoltes)
 *   7. nb_incidents_valides
 *   8. gravite_moyenne des incidents validés
 *
 * Seuil N = 12 : en dessous, l'estimation est indicative.
 * Version du modèle : v1.0-8var.
 */
class EstimationService
{
    public const VERSION_MODELE = 'v1.0-8var';
    public const SEUIL_N = 12;

    public function estimer(Campagne $campagne): Prediction
    {
        $campagne->load(['parcelle', 'variete']);

        // 1. Variables — requêtes directes SANS Global Scope (isolation explicite)
        $rendementRef = (string) ($campagne->variete?->rendement_reference ?? '4.00');
        $cycleJours   = (int) ($campagne->variete?->cycle_jours ?? 120);
        $superficie   = (string) ($campagne->parcelle?->superficie_ha ?? '1.00');
        $budgetEau    = (string) $campagne->budget_eau_m3;

        // ⚠️ IMPORTANT : on utilise withoutGlobalScope('exploitation')
        // car le service peut être appelé depuis un listener (pas d'utilisateur connecté)
        $eauUtilisee = (string) Irrigation::withoutGlobalScope('exploitation')
            ->where('campagne_id', $campagne->id)
            ->sum('volume_m3');

        $totalRecolte = (string) Recolte::withoutGlobalScope('exploitation')
            ->where('campagne_id', $campagne->id)
            ->sum('quantite_kg');

        $incidentsValides = Incident::withoutGlobalScope('exploitation')
            ->where('campagne_id', $campagne->id)
            ->where('statut', 'valide')
            ->get();

        $nbIncidents    = $incidentsValides->count();
        $graviteMoyenne = $nbIncidents > 0
            ? (string) round($incidentsValides->avg('gravite'), 2)
            : '0.00';

        // 2. Facteur eau (0 à 1)
        $facteurEau = '1.00';
        if (bccomp($budgetEau, '0', 2) === 1) {
            $ratio = bcdiv($eauUtilisee, $budgetEau, 4);
            $facteurEau = bccomp($ratio, '1', 4) === 1 ? '1.00' : $ratio;
        }

        // 3. Facteur incidents (0.5 à 1)
        $facteurIncidents = bcsub('1', bcdiv($graviteMoyenne, '10', 4), 4);
        if (bccomp($facteurIncidents, '0.5', 4) === -1) {
            $facteurIncidents = '0.50';
        }

        // 4. Rendement estimé (kg/ha)
        $rendementEstime = bcmul($rendementRef, $facteurEau, 4);
        $rendementEstime = bcmul($rendementEstime, $facteurIncidents, 4);

        // 5. Valeur totale (kg)
        $valeur = bcmul($rendementEstime, $superficie, 2);
        $valeur = bcadd($valeur, $totalRecolte, 2);

        // 6. Bornes ±20 %
        $borneBasse = bcmul($valeur, '0.80', 2);
        $borneHaute = bcmul($valeur, '1.20', 2);

        // 7. Nombre de campagnes terminées (sans Global Scope)
        $nbCampagnes = Campagne::withoutGlobalScope('exploitation')
            ->where('exploitation_id', $campagne->exploitation_id)
            ->where('statut', 'terminee')
            ->count();

        // 8. Métriques
        $metriques = [
            'rendement_reference'  => $rendementRef,
            'cycle_jours'          => $cycleJours,
            'superficie_ha'        => $superficie,
            'budget_eau_m3'        => $budgetEau,
            'eau_utilisee'         => $eauUtilisee,
            'total_recolte_kg'     => $totalRecolte,
            'nb_incidents_valides' => $nbIncidents,
            'gravite_moyenne'      => $graviteMoyenne,
            'facteur_eau'          => $facteurEau,
            'facteur_incidents'    => $facteurIncidents,
            'rendement_estime'     => $rendementEstime,
            'fiable'               => $nbCampagnes >= self::SEUIL_N,
        ];

        // 9. Enregistrer la prédiction
        $prediction = DB::transaction(function () use ($campagne, $valeur, $borneBasse, $borneHaute, $nbCampagnes, $nbIncidents, $metriques) {
            return Prediction::create([
                'exploitation_id'    => $campagne->exploitation_id,
                'campagne_id'        => $campagne->id,
                'valeur'             => $valeur,
                'borne_basse'        => $borneBasse,
                'borne_haute'        => $borneHaute,
                'version_modele'     => self::VERSION_MODELE,
                'nb_campagnes'       => $nbCampagnes,
                'incidents_integres' => $nbIncidents > 0,
                'lambda'             => null,
                'metriques'          => $metriques,
            ]);
        });

        AuditService::log(
            'estimation_calculee',
            'Prediction',
            $prediction->id,
            ResultatAudit::Succes,
            ['campagne_id' => $campagne->id, 'valeur' => $valeur],
            $campagne->exploitation_id
        );

        return $prediction;
    }

    public function dernierePrediction(Campagne $campagne): ?Prediction
    {
        return Prediction::where('campagne_id', $campagne->id)
            ->orderByDesc('id')
            ->first();
    }
}