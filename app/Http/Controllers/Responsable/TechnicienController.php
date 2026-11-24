<?php

namespace App\Http\Controllers\Responsable;

use App\Enums\ResultatAudit;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Technicien\StoreTechnicienRequest;
use App\Http\Requests\Technicien\UpdateTechnicienRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TechnicienController extends Controller
{
    public function index(): View
    {
        // User n'a PAS de Global Scope : filtre EXPLICITE par exploitation
        $techniciens = User::where('exploitation_id', auth()->user()->exploitation_id)
            ->where('role', Role::Technicien)
            ->orderBy('nom')
            ->paginate(15);

        return view('responsable.techniciens.index', compact('techniciens'));
    }

    public function create(): View
    {
        return view('responsable.techniciens.create');
    }

    public function store(StoreTechnicienRequest $request): RedirectResponse
    {
        // Rôle et exploitation IMPOSÉS côté serveur (jamais lus du formulaire)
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
        // La Policy a déjà autorisé l'accès
        return view('responsable.techniciens.edit', compact('technicien'));
    }

    public function update(UpdateTechnicienRequest $request, User $technicien): RedirectResponse
    {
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
        // Sécurité : on ne peut pas désactiver un non-technicien via cette route
        if ($technicien->role !== Role::Technicien) {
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