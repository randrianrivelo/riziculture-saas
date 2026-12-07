<?php

namespace App\Http\Controllers;

use App\Models\Campagne;
use App\Models\JournalAudit;
use App\Models\Recolte;
use App\Models\User;
use App\Services\MeteoService;
use App\Services\TableauDeBordService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function __construct(
        private TableauDeBordService $tableau,
        private MeteoService $meteo
    ) {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->role?->value === 'administrateur') {
            $statsAdmin = [
                'connexions' => JournalAudit::where('action', 'connexion_reussie')->count(),
                'utilisateurs' => User::count(),
                'exploitations' => \App\Models\Exploitation::count(),
            ];

            $meilleureRecolte = Recolte::with(['campagne', 'campagne.exploitation'])
                ->orderByDesc('quantite_kg')
                ->first();

            // Données pour le graphique des connexions
            $chartLabels = [];
            $chartValues = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $chartLabels[] = $date->format('d/m');
                $chartValues[] = JournalAudit::where('action', 'connexion_reussie')
                    ->whereDate('created_at', $date)
                    ->count();
            }

            return view('tableau-de-bord', compact('statsAdmin', 'meilleureRecolte', 'chartLabels', 'chartValues'));
        }

        // Responsable / Technicien
        $stats = $this->tableau->pourExploitation($user->exploitation_id);
        $meteo = null;
        if ($user->exploitation) {
            $meteo = $this->meteo->pourExploitation($user->exploitation);
        }

        $chartRecoltes = $this->getChartRecoltes($user->exploitation_id);

        return view('tableau-de-bord', compact('stats', 'meteo', 'chartRecoltes'));
    }

    private function getChartRecoltes(int $exploitationId): array
    {
        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->translatedFormat('M Y');
            $total = Recolte::where('exploitation_id', $exploitationId)
                ->whereYear('date_recolte', $date->year)
                ->whereMonth('date_recolte', $date->month)
                ->sum('quantite_kg');
            $values[] = (float) $total;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}