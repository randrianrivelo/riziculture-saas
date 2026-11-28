<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recolte\StoreRecolteRequest;
use App\Models\Campagne;
use App\Models\Recolte;
use App\Services\RecolteService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecolteController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private RecolteService $recoltes)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Recolte::class);

        $recoltes = Recolte::with(['campagne', 'user'])
            ->orderByDesc('date_recolte')
            ->paginate(15);

        $total = Recolte::sum('quantite_kg');

        return view('recoltes.index', compact('recoltes', 'total'));
    }

    public function store(StoreRecolteRequest $request, Campagne $campagne): RedirectResponse
    {
        $this->authorize('create', Recolte::class);

        try {
            $this->recoltes->enregistrer($campagne, $request->user(), $request->validated());
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['quantite_kg' => $e->getMessage()]);
        }

        return redirect()->route('campagnes.show', $campagne)
            ->with('status', __('messages.recolte.enregistree'));
    }
}