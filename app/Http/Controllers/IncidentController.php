<?php

namespace App\Http\Controllers;

use App\Enums\StatutIncident;
use App\Exceptions\IncidentDejaDecideException;
use App\Http\Requests\Incident\DeciderIncidentRequest;
use App\Http\Requests\Incident\StoreIncidentRequest;
use App\Models\Campagne;
use App\Models\Incident;
use App\Services\IncidentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncidentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private IncidentService $incidents)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Incident::class);

        $statut = $request->input('statut');
        $search = $request->input('search');

        $incidents = Incident::with(['campagne', 'declarant', 'validateur'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('type', 'like', "%{$search}%")
                        ->orWhere('gravite', 'like', "%{$search}%")
                        ->orWhereHas('campagne', fn ($campagne) => $campagne->where('nom', 'like', "%{$search}%"));
                });
            })
            ->when($statut, fn ($q, $s) => $q->where('statut', $s))
            ->orderByDesc('date_incident')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'en_attente' => Incident::where('statut', 'en_attente')->count(),
            'valide' => Incident::where('statut', 'valide')->count(),
            'rejete' => Incident::where('statut', 'rejete')->count(),
        ];

        return view('incidents.index', compact('incidents', 'statut', 'search', 'stats'));
    }

    public function store(StoreIncidentRequest $request, Campagne $campagne): RedirectResponse
    {
        $this->authorize('declarer', Incident::class);
        $this->incidents->declarer($campagne, $request->user(), $request->validated());

        return redirect()->route('campagnes.show', $campagne)
            ->with('status', __('messages.incident.declare'));
    }

    public function decider(DeciderIncidentRequest $request, Incident $incident): RedirectResponse
    {
        try {
            $this->incidents->decider(
                $incident,
                $request->user(),
                StatutIncident::from($request->validated('decision'))
            );
        } catch (IncidentDejaDecideException $e) {
            return back()->withErrors(['decision' => $e->getMessage()]);
        }

        return redirect()->route('incidents.index')
            ->with('status', __('messages.incident.decide'));
    }
}
