<?php

namespace App\Http\Controllers;

use App\Exceptions\BudgetEauDepasseException;
use App\Http\Requests\Irrigation\StoreIrrigationRequest;
use App\Models\Campagne;
use App\Services\IrrigationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;

class IrrigationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private IrrigationService $irrigations)
    {
    }

    public function store(StoreIrrigationRequest $request, Campagne $campagne): RedirectResponse
    {
        $this->authorize('create', [\App\Models\Irrigation::class, $campagne]);

        try {
            $this->irrigations->enregistrer(
                $campagne,
                (string) $request->validated('volume_m3'),
                $request->validated('date_irrigation'),
                $request->user(),
                $request->validated('observation')
            );
        } catch (BudgetEauDepasseException $e) {
            return back()->withInput()->withErrors(['volume_m3' => $e->getMessage()]);
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['volume_m3' => $e->getMessage()]);
        }

        return redirect()->route('campagnes.show', $campagne)
            ->with('status', __('messages.irrigation.enregistree'));
    }
}