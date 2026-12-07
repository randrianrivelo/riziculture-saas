<?php

namespace App\Http\Controllers;

use App\Enums\StatutCampagne;
use App\Exceptions\CampagneActiveExistanteException;
use App\Http\Requests\Campagne\StoreCampagneRequest;
use App\Models\Campagne;
use App\Models\Parcelle;
use App\Models\VarieteRiz;
use App\Services\CampagneService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampagneController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private CampagneService $campagnes)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Campagne::class);

        $statut = $request->input('statut');
        $search = $request->input('search');

        $campagnes = Campagne::with(['parcelle', 'variete'])
            ->when($statut, fn ($q, $s) => $q->where('statut', $s))
            ->when($search, fn ($q, $s) => $q->where('nom', 'like', "%{$s}%"))
            ->orderByDesc('date_debut')
            ->paginate(15)
            ->withQueryString();

        $parcelles = Parcelle::orderBy('code')->get();

        $stats = [
            'total' => Campagne::count(),
            'actives' => Campagne::where('statut', 'active')->count(),
            'terminees' => Campagne::where('statut', 'terminee')->count(),
        ];

        return view('campagnes.index', compact('campagnes', 'parcelles', 'statut', 'stats'));
    }

    public function create(): View
    {
        $this->authorize('create', Campagne::class);
        $parcelles = Parcelle::where('etat', 'active')->orderBy('code')->get();
        $varietes  = VarieteRiz::where('archive', false)->orderBy('nom')->get();
        return view('campagnes.create', compact('parcelles', 'varietes'));
    }

    public function store(StoreCampagneRequest $request): RedirectResponse
    {
        try {
            $campagne = $this->campagnes->creer($request->validated());
        } catch (CampagneActiveExistanteException $e) {
            return back()->withInput()->withErrors(['parcelle_id' => $e->getMessage()]);
        }

        return redirect()->route('campagnes.show', $campagne)
            ->with('status', __('messages.campagne.creee'));
    }

    public function show(Campagne $campagne): View
    {
        $this->authorize('view', $campagne);
        $campagne->load(['parcelle', 'variete']);

        // 1. Données d'eau
        $eauUtilisee = (string) $campagne->irrigations()->sum('volume_m3');
        $budget      = (string) $campagne->budget_eau_m3;
        $eauRestante = bcsub($budget, $eauUtilisee, 2);

        $pourcentage = bccomp($budget, '0', 2) > 0
            ? (int) bcdiv(bcmul($eauUtilisee, '100', 2), $budget, 0)
            : 0;
        $pourcentage = max(0, min(100, $pourcentage));

        // 2. Alerte de récolte (basée sur le cycle de la variété)
        $joursDepuisSemis = $campagne->date_debut ? now()->diffInDays($campagne->date_debut) : 0;
        $cycleJours = $campagne->variete?->cycle_jours ?? 120;
        
        $estPretPourRecolte = false;
        $alerteRecolte = null;
        
        if ($campagne->statut->value === 'active' && $joursDepuisSemis >= ($cycleJours - 7)) {
            $estPretPourRecolte = true;
            $alerteRecolte = "La récolte est prévue dans moins de 7 jours (Cycle : {$cycleJours} jours, Semé il y a {$joursDepuisSemis} jours).";
        }

        return view('campagnes.show', compact(
            'campagne', 'eauUtilisee', 'eauRestante', 'pourcentage', 
            'estPretPourRecolte', 'alerteRecolte'
        ));
    }

    public function cloturer(Campagne $campagne): RedirectResponse
    {
        $this->authorize('update', $campagne);
        try {
            $this->campagnes->cloturer($campagne);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['statut' => $e->getMessage()]);
        }
        return redirect()->route('campagnes.show', $campagne)
            ->with('status', __('messages.campagne.cloturee'));
    }
}