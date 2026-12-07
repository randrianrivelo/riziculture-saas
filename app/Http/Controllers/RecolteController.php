<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recolte\StoreRecolteRequest;
use App\Models\Campagne;
use App\Models\Recolte;
use App\Services\RecolteService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecolteController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private RecolteService $recoltes)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Recolte::class);

        $search = $request->input('search');

        $recoltes = Recolte::with(['campagne', 'user'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('date_recolte', 'like', "%{$search}%")
                        ->orWhereHas('campagne', fn ($campagne) => $campagne->where('nom', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('date_recolte')
            ->paginate(15)
            ->withQueryString();

        $total = (string) Recolte::sum('quantite_kg');

        // Données pour le graphique (Récoltes par campagne)
        $parCampagne = Recolte::select('campagne_id', \Illuminate\Support\Facades\DB::raw('SUM(quantite_kg) as total'))
            ->with('campagne:id,nom')
            ->groupBy('campagne_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $chartLabels = $parCampagne->map(fn($r) => $r->campagne?->nom ?? 'Inconnue')->toArray();
        $chartValues = $parCampagne->pluck('total')->toArray();

        return view('recoltes.index', compact('recoltes', 'total', 'chartLabels', 'chartValues', 'search'));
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
