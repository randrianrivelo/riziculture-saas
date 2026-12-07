<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DemoController extends Controller
{
    public function index(): View
    {
        // Toutes les données sont factices et codées en dur.
        // Aucune requête sur les tables métier n'est effectuée.
        $stats = [
            'campagnes_actives' => 4,
            'eau_restante' => '1 250',
            'total_recolte_kg' => '12 450',
            'marge' => '2 450 000',
        ];

        // Données du graphique (exemple)
        $chartRecoltes = [
            'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
            'values' => [1200, 1900, 1500, 2200, 1800, 2500],
        ];

        // Dernières activités factices
        $activites = [
            ['type' => 'irrigation', 'date' => now()->subDays(1), 'libelle' => 'Irrigation 150 m³ — Parcelle P1-1'],
            ['type' => 'recolte', 'date' => now()->subDays(3), 'libelle' => 'Récolte 1 200 kg — Campagne Makalioka'],
            ['type' => 'incident', 'date' => now()->subDays(5), 'libelle' => 'Cyclone — Gravité 4 (validé)'],
            ['type' => 'irrigation', 'date' => now()->subDays(7), 'libelle' => 'Irrigation 80 m³ — Parcelle P1-2'],
            ['type' => 'recolte', 'date' => now()->subDays(10), 'libelle' => 'Récolte 800 kg — Campagne X265'],
        ];

        return view('demo', compact('stats', 'chartRecoltes', 'activites'));
    }
}