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

        $statut   = $request->input('statut');
        $parcelle = $request->input('parcelle_id');

        $campagnes = Campagne::with(['parcelle', 'variete'])
            ->when($statut, fn ($q, $s) => $q->where('statut', $s))
            ->when($parcelle, fn ($q, $p) => $q->where('parcelle_id', $p))
            ->orderByDesc('date_debut')
            ->paginate(15)
            ->withQueryString();

        $parcelles = Parcelle::orderBy('code')->get();

        return view('campagnes.index', compact('campagnes', 'parcelles', 'statut', 'parcelle'));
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

        // Eau utilisée : somme SQL (jamais de float)
        $eauUtilisee = (string) $campagne->irrigations()->sum('volume_m3');
        $budget      = (string) $campagne->budget_eau_m3;
        $eauRestante = bcsub($budget, $eauUtilisee, 2);

        // Pourcentage pour la barre de progression (bcmath, sans float)
        $pourcentage = bccomp($budget, '0', 2) > 0
            ? (int) bcdiv(bcmul($eauUtilisee, '100', 2), $budget, 0)
            : 0;
        $pourcentage = max(0, min(100, $pourcentage));

        return view('campagnes.show', compact('campagne', 'eauUtilisee', 'eauRestante', 'pourcentage'));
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