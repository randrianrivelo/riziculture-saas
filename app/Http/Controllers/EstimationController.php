<?php

namespace App\Http\Controllers;

use App\Models\Campagne;
use App\Services\EstimationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EstimationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private EstimationService $estimations)
    {
    }

    // NOUVELLE MÉTHODE
    public function index(): View
    {
        // On liste toutes les campagnes de l'exploitation
        $campagnes = Campagne::with(['parcelle', 'variete'])
            ->orderByDesc('date_debut')
            ->paginate(10);

        // Pour chaque campagne, on récupère sa dernière prédiction
        $predictions = [];
        foreach ($campagnes as $campagne) {
            $predictions[$campagne->id] = $this->estimations->dernierePrediction($campagne);
        }

        return view('estimations.index', compact('campagnes', 'predictions'));
    }

    public function show(Campagne $campagne): View
    {
        $this->authorize('view', $campagne);
        $prediction = $this->estimations->dernierePrediction($campagne);
        return view('estimations.show', compact('campagne', 'prediction'));
    }

    public function recalculer(Campagne $campagne): RedirectResponse
    {
        $this->authorize('update', $campagne);
        $this->estimations->estimer($campagne);
        return redirect()->route('estimations.show', $campagne)
            ->with('status', __('messages.estimation.recalculee'));
    }
}