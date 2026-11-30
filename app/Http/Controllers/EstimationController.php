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