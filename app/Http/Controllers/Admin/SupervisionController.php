<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exploitation;
use App\Models\JournalAudit;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

class SupervisionController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('viewAny', Exploitation::class);

        $stats = [
            'exploitations_actives' => Exploitation::where('statut', 'active')->count(),
            'utilisateurs_total'    => User::count(),
            'administrateurs'       => User::where('role', 'administrateur')->count(),
            'responsables'          => User::where('role', 'responsable')->count(),
            'techniciens'           => User::where('role', 'technicien')->count(),
            'journal_entrees'       => JournalAudit::count(),
        ];

        $dernieres_connexions = JournalAudit::where('action', 'connexion_reussie')
            ->with('user:id,nom,email')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('admin.supervision.index', compact('stats', 'dernieres_connexions'));
    }
}