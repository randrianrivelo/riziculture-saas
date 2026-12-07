<?php

namespace App\Http\Controllers\Responsable;

use App\Enums\ResultatAudit;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Technicien\StoreTechnicienRequest;
use App\Http\Requests\Technicien\UpdateTechnicienRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TechnicienController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $techniciens = User::where('exploitation_id', auth()->user()->exploitation_id)
            ->where('role', Role::Technicien)
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('responsable.techniciens.index', compact('techniciens', 'search'));
    }

    public function create(): View
    {
        $this->authorize('createTechnicien', User::class);
        return view('responsable.techniciens.create');
    }

    public function store(StoreTechnicienRequest $request): RedirectResponse
    {
        $technicien = new User();
        $technicien->nom             = $request->validated('nom');
        $technicien->email           = $request->validated('email');
        $technicien->telephone       = $request->validated('telephone');
        $technicien->password        = Hash::make($request->validated('password'));
        $technicien->role            = Role::Technicien;
        $technicien->exploitation_id = auth()->user()->exploitation_id;
        $technicien->actif           = true;
        $technicien->save();

        AuditService::log(
            'technicien_cree',
            'User',
            $technicien->id,
            ResultatAudit::Succes,
            ['email' => $technicien->email],
            $technicien->exploitation_id
        );

        return redirect()->route('responsable.techniciens.index')
            ->with('status', __('messages.technicien.cree'));
    }

    public function edit(User $technicien): View
    {
        // Vérification explicite : le technicien doit être de la même exploitation
        // et avoir le rôle technicien (User n'a pas de Global Scope)
        $this->authorize('update', $technicien);

        if ($technicien->exploitation_id !== auth()->user()->exploitation_id
            || $technicien->role !== Role::Technicien) {
            abort(403);
        }

        return view('responsable.techniciens.edit', compact('technicien'));
    }

    public function update(UpdateTechnicienRequest $request, User $technicien): RedirectResponse
    {
        // Double barrière : Policy + vérification explicite
        $this->authorize('update', $technicien);

        if ($technicien->exploitation_id !== auth()->user()->exploitation_id
            || $technicien->role !== Role::Technicien) {
            abort(403);
        }

        $technicien->nom       = $request->validated('nom');
        $technicien->email     = $request->validated('email');
        $technicien->telephone = $request->validated('telephone');

        if ($request->filled('password')) {
            $technicien->password = Hash::make($request->validated('password'));
        }

        $technicien->save();

        AuditService::log(
            'technicien_modifie',
            'User',
            $technicien->id,
            ResultatAudit::Succes,
            ['email' => $technicien->email],
            $technicien->exploitation_id
        );

        return redirect()->route('responsable.techniciens.index')
            ->with('status', __('messages.technicien.modifie'));
    }

    public function toggleActif(User $technicien): RedirectResponse
    {
        $this->authorize('update', $technicien);

        if ($technicien->exploitation_id !== auth()->user()->exploitation_id
            || $technicien->role !== Role::Technicien) {
            abort(403);
        }

        $technicien->actif = ! $technicien->actif;
        $technicien->save();

        AuditService::log(
            $technicien->actif ? 'technicien_active' : 'technicien_desactive',
            'User',
            $technicien->id,
            ResultatAudit::Succes,
            [],
            $technicien->exploitation_id
        );

        return back()->with('status', __('messages.technicien.statut_modifie'));
    }
}
