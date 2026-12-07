<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ResultatAudit;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $users = User::with('exploitation')
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function changeRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:administrateur,responsable,technicien'],
        ]);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['role' => __('messages.admin.auto_modification_interdite')]);
        }

        $user->role = Role::from($data['role']);
        $user->save();

        AuditService::log(
            'changement_role',
            'User',
            $user->id,
            ResultatAudit::Succes,
            ['nouveau_role' => $user->role->value],
            $user->exploitation_id
        );

        return back()->with('status', __('messages.admin.role_modifie'));
    }

    public function toggleActif(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['actif' => __('messages.admin.auto_desactivation_interdite')]);
        }

        $user->actif = ! $user->actif;
        $user->save();

        AuditService::log(
            $user->actif ? 'compte_active' : 'compte_desactive',
            'User',
            $user->id,
            ResultatAudit::Succes,
            [],
            $user->exploitation_id
        );

        return back()->with('status', __('messages.admin.compte_modifie'));
    }
}
