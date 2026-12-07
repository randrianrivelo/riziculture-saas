<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Models\Campagne;
use App\Models\Incident;
use App\Models\Irrigation;
use App\Models\MouvementStock;
use App\Models\Prediction;
use App\Models\Recolte;
use Illuminate\Support\Facades\DB;

class EstimationService
{
    public const VERSION_MODELE = 'v2.0-11var';
    public const SEUIL_N = 12;

    public function estimer(Campagne $campagne): Prediction
    {
        $campagne->load(['parcelle', 'variete']);

        $rendementRef = (string) ($campagne->variete?->rendement_reference ?? '4.00');
        $superficie   = (string) ($campagne->parcelle?->superficie_ha ?? '1.00');
        $budgetEau    = (string) $campagne->budget_eau_m3;

        $eauUtilisee = (string) Irrigation::withoutGlobalScopes()
            ->where('campagne_id', $campagne->id)
            ->sum('volume_m3');

        $totalRecolte = (string) Recolte::withoutGlobalScopes()
            ->where('campagne_id', $campagne->id)
            ->sum('quantite_kg');

        $incidentsValides = Incident::withoutGlobalScopes()
            ->where('campagne_id', $campagne->id)
            ->where('statut', 'valide')
            ->get();
        $nbIncidents = $incidentsValides->count();
        $graviteMoyenne = $nbIncidents > 0 ? (string) round($incidentsValides->avg('gravite'), 2) : '0.00';

        $engraisConsommes = (string) MouvementStock::withoutGlobalScopes()
            ->where('campagne_id', $campagne->id)
            ->where('type', 'consommation')
            ->whereHas('intrant', fn($q) => $q->where('type', 'engrais'))
            ->sum('quantite');

        $nbActivites = \App\Models\Activite::withoutGlobalScopes()
            ->where('campagne_id', $campagne->id)
            ->count();

        $meteoRecente = \App\Models\MeteoReleve::where('exploitation_id', $campagne->exploitation_id)
            ->orderByDesc('date_releve')
            ->take(7)
            ->get();
        $pluieTotale = $meteoRecente->sum('pluie_mm');
        
        $facteurRisque = '1.00';
        if ($pluieTotale > 150) {
            $facteurRisque = '0.70';
        } elseif ($pluieTotale < 5 && $meteoRecente->count() > 0) {
            $facteurRisque = '0.80';
        }

        $facteurEau = '1.00';
        if (bccomp($budgetEau, '0', 2) === 1) {
            $ratio = bcdiv($eauUtilisee, $budgetEau, 4);
            $facteurEau = bccomp($ratio, '1', 4) === 1 ? '1.00' : $ratio;
        }

        $facteurIncidents = bcsub('1', bcdiv($graviteMoyenne, '10', 4), 4);
        if (bccomp($facteurIncidents, '0.5', 4) === -1) {
            $facteurIncidents = '0.50';
        }

        $facteurIntrants = bccomp($engraisConsommes, '0', 3) === 1 ? '1.10' : '1.00';
        $bonusActivites = min($nbActivites * 0.05, 0.20);
        $facteurActivites = bcadd('1', (string) $bonusActivites, 2);

        $rendementEstime = bcmul($rendementRef, $facteurEau, 4);
        $rendementEstime = bcmul($rendementEstime, $facteurIncidents, 4);
        $rendementEstime = bcmul($rendementEstime, $facteurIntrants, 4);
        $rendementEstime = bcmul($rendementEstime, $facteurActivites, 4);
        $rendementEstime = bcmul($rendementEstime, $facteurRisque, 4);

        $valeur = bcmul($rendementEstime, $superficie, 2);
        $valeur = bcadd($valeur, $totalRecolte, 2);

        $borneBasse = bcmul($valeur, '0.80', 2);
        $borneHaute = bcmul($valeur, '1.20', 2);

        $nbCampagnes = Campagne::withoutGlobalScopes()
            ->where('exploitation_id', $campagne->exploitation_id)
            ->where('statut', 'terminee')
            ->count();

        $metriques = [
            'rendement_reference'  => $rendementRef,
            'superficie_ha'        => $superficie,
            'budget_eau_m3'        => $budgetEau,
            'eau_utilisee'         => $eauUtilisee,
            'total_recolte_kg'     => $totalRecolte,
            'nb_incidents_valides' => $nbIncidents,
            'gravite_moyenne'      => $graviteMoyenne,
            'engrais_consommes'    => $engraisConsommes,
            'nb_activites'         => $nbActivites,
            'facteur_eau'          => $facteurEau,
            'facteur_incidents'    => $facteurIncidents,
            'facteur_intrants'     => $facteurIntrants,
            'facteur_activites'    => $facteurActivites,
            'facteur_risque_meteo' => $facteurRisque,
            'rendement_estime'     => $rendementEstime,
            'fiable'               => $nbCampagnes >= self::SEUIL_N,
        ];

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
            'estimation_calculee', 'Prediction', $prediction->id, ResultatAudit::Succes,
            ['campagne_id' => $campagne->id, 'valeur' => $valeur], $campagne->exploitation_id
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