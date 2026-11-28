<?php

namespace App\Http\Controllers;

use App\Http\Requests\Finance\StoreTransactionRequest;
use App\Models\Campagne;
use App\Models\TransactionFinanciere;
use App\Services\FinanceService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionFinanciereController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private FinanceService $finances)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', TransactionFinanciere::class);

        $type = $request->input('type');

        $transactions = TransactionFinanciere::with('campagne')
            ->when($type, fn ($q, $t) => $q->where('type', $t))
            ->orderByDesc('date_operation')
            ->paginate(20);

        $recettes = (string) TransactionFinanciere::where('type', 'recette')->sum('montant');
        $depenses = (string) TransactionFinanciere::where('type', 'depense')->sum('montant');
        $marge    = bcsub($recettes, $depenses, 2);

        return view('finances.index', compact('transactions', 'type', 'recettes', 'depenses', 'marge'));
    }

    public function create(): View
    {
        $this->authorize('create', TransactionFinanciere::class);

        $campagnes = Campagne::orderByDesc('date_debut')->get();

        return view('finances.create', compact('campagnes'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $this->finances->enregistrer($request->user(), $request->validated());

        return redirect()->route('finances.index')
            ->with('status', __('messages.finance.enregistree'));
    }
}