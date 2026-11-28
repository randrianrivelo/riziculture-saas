<?php

namespace App\Services;

use App\Models\Campagne;
use App\Models\Incident;
use App\Models\Intrant;
use App\Models\Recolte;
use App\Models\TransactionFinanciere;
use Illuminate\Support\Facades\Cache;

/**
 * Agrège les données du tableau de bord par exploitation.
 *
 * Le cache est invalidé par l'événement DonneesExploitationModifiees
 * (dispatché par StockService, RecolteService, FinanceService, etc.).
 * Clé de cache : tableau_bord_<exploitation_id>. TTL : 5 minutes.
 */
class TableauDeBordService
{
    private const TTL = 300;

    public function pourExploitation(int $exploitationId): array
    {
        return Cache::remember(
            'tableau_bord_' . $exploitationId,
            self::TTL,
            fn () => $this->calculer($exploitationId)
        );
    }

    private function calculer(int $exploitationId): array
    {
        // Campagnes actives
        $campagnesActives = Campagne::where('exploitation_id', $exploitationId)
            ->where('statut', 'active')
            ->count();

        // Eau : somme des budgets des campagnes actives + somme des irrigations
        $budgetTotal = (string) Campagne::where('exploitation_id', $exploitationId)
            ->where('statut', 'active')
            ->sum('budget_eau_m3');

        $eauUtilisee = (string) \App\Models\Irrigation::where('exploitation_id', $exploitationId)
            ->whereHas('campagne', fn ($q) => $q->where('statut', 'active'))
            ->sum('volume_m3');

        // Récoltes totales
        $totalRecolte = (string) Recolte::where('exploitation_id', $exploitationId)->sum('quantite_kg');

        // Finances
        $recettes = (string) TransactionFinanciere::where('exploitation_id', $exploitationId)
            ->where('type', 'recette')->sum('montant');
        $depenses = (string) TransactionFinanciere::where('exploitation_id', $exploitationId)
            ->where('type', 'depense')->sum('montant');
        $marge = bcsub($recettes, $depenses, 2);

        // Alertes stock : intrants dont stock_actuel <= seuil_critique
        $alertesStock = Intrant::where('exploitation_id', $exploitationId)
            ->where('actif', true)
            ->whereColumn('stock_actuel', '<=', 'seuil_critique')
            ->orderBy('nom')
            ->get(['id', 'nom', 'stock_actuel', 'seuil_critique', 'unite']);

        // Dernières activités (irrigations, récoltes, incidents récents)
        $dernieresActivites = $this->dernieresActivites($exploitationId);

        // Incidents en attente
        $incidentsEnAttente = Incident::where('exploitation_id', $exploitationId)
            ->where('statut', 'en_attente')
            ->count();

        return [
            'campagnes_actives'    => $campagnesActives,
            'budget_eau_total'     => $budgetTotal,
            'eau_utilisee'         => $eauUtilisee,
            'eau_restante'         => bcsub($budgetTotal, $eauUtilisee, 2),
            'total_recolte_kg'     => $totalRecolte,
            'recettes'             => $recettes,
            'depenses'             => $depenses,
            'marge'                => $marge,
            'alertes_stock'        => $alertesStock,
            'incidents_en_attente' => $incidentsEnAttente,
            'dernieres_activites'  => $dernieresActivites,
        ];
    }

    private function dernieresActivites(int $exploitationId): array
    {
        $activites = collect();

        // Dernières irrigations
        \App\Models\Irrigation::where('exploitation_id', $exploitationId)
            ->with('campagne:id,nom')
            ->orderByDesc('date_irrigation')
            ->limit(5)
            ->get()
            ->each(fn ($i) => $activites->push([
                'type'   => 'irrigation',
                'date'   => $i->date_irrigation,
                'libelle'=> $i->volume_m3 . ' m³ — ' . ($i->campagne?->nom ?? ''),
            ]));

        // Dernières récoltes
        Recolte::where('exploitation_id', $exploitationId)
            ->with('campagne:id,nom')
            ->orderByDesc('date_recolte')
            ->limit(5)
            ->get()
            ->each(fn ($r) => $activites->push([
                'type'   => 'recolte',
                'date'   => $r->date_recolte,
                'libelle'=> $r->quantite_kg . ' kg — ' . ($r->campagne?->nom ?? ''),
            ]));

        // Derniers incidents
        Incident::where('exploitation_id', $exploitationId)
            ->with('campagne:id,nom')
            ->orderByDesc('date_incident')
            ->limit(5)
            ->get()
            ->each(fn ($i) => $activites->push([
                'type'   => 'incident',
                'date'   => $i->date_incident,
                'libelle'=> __('messages.incident.type_' . $i->type->value) . ' — ' . ($i->campagne?->nom ?? ''),
            ]));

        return $activites
            ->sortByDesc('date')
            ->take(8)
            ->values()
            ->all();
    }
}