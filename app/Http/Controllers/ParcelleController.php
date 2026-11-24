<?php

namespace App\Http\Controllers;

use App\Enums\ResultatAudit;
use App\Http\Requests\Parcelle\StoreParcelleRequest;
use App\Http\Requests\Parcelle\UpdateParcelleRequest;
use App\Models\Parcelle;
use App\Services\AuditService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParcelleController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Parcelle::class);

        $recherche = $request->input('q');

        $parcelles = Parcelle::query()
            ->when($recherche, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('nom', 'like', "%{$q}%");
                });
            })
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        return view('parcelles.index', compact('parcelles', 'recherche'));
    }

    public function create(): View
    {
        $this->authorize('create', Parcelle::class);
        return view('parcelles.create');
    }

    public function store(StoreParcelleRequest $request): RedirectResponse
    {
        $parcelle = Parcelle::create($request->validated());

        AuditService::log(
            'parcelle_creee',
            'Parcelle',
            $parcelle->id,
            ResultatAudit::Succes,
            ['code' => $parcelle->code, 'nom' => $parcelle->nom],
            $parcelle->exploitation_id
        );

        return redirect()->route('parcelles.index')
            ->with('status', __('messages.parcelle.creee'));
    }

    public function show(Parcelle $parcelle): View
    {
        $this->authorize('view', $parcelle);
        return view('parcelles.show', compact('parcelle'));
    }

    public function edit(Parcelle $parcelle): View
    {
        $this->authorize('update', $parcelle);
        return view('parcelles.edit', compact('parcelle'));
    }

    public function update(UpdateParcelleRequest $request, Parcelle $parcelle): RedirectResponse
    {
        $parcelle->update($request->validated());

        AuditService::log(
            'parcelle_modifiee',
            'Parcelle',
            $parcelle->id,
            ResultatAudit::Succes,
            ['code' => $parcelle->code],
            $parcelle->exploitation_id
        );

        return redirect()->route('parcelles.index')
            ->with('status', __('messages.parcelle.modifiee'));
    }

    /**
     * Désactivation (pas de suppression) : une parcelle liée à des campagnes
     * ne doit jamais être supprimée pour préserver l'historique.
     */
    public function toggleEtat(Parcelle $parcelle): RedirectResponse
    {
        $this->authorize('update', $parcelle);

        if ($parcelle->etat->value === 'active') {
            // Vérifier qu'aucune campagne active n'est en cours sur cette parcelle
            $aCampagneActive = $parcelle->campagnes()
                ->where('statut', 'active')
                ->exists();

            if ($aCampagneActive) {
                return back()->withErrors([
                    'etat' => __('messages.parcelle.campagne_active_en_cours'),
                ]);
            }

            $parcelle->etat = \App\Enums\EtatParcelle::Desactivee;
            $action = 'parcelle_desactivee';
        } else {
            $parcelle->etat = \App\Enums\EtatParcelle::Active;
            $action = 'parcelle_activee';
        }

        $parcelle->save();

        AuditService::log(
            $action,
            'Parcelle',
            $parcelle->id,
            ResultatAudit::Succes,
            ['etat' => $parcelle->etat->value],
            $parcelle->exploitation_id
        );

        return back()->with('status', __('messages.parcelle.etat_modifie'));
    }
}