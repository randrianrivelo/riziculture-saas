<?php

namespace App\Http\Controllers;

use App\Enums\ResultatAudit;
use App\Http\Requests\Stock\StoreIntrantRequest;
use App\Models\Intrant;
use App\Services\AuditService;
use App\Services\StockService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IntrantController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private StockService $stocks)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Intrant::class);
        $intrants = Intrant::orderBy('nom')->paginate(15);
        return view('intrants.index', compact('intrants'));
    }

    public function create(): View
    {
        $this->authorize('create', Intrant::class);
        return view('intrants.create');
    }

    public function store(StoreIntrantRequest $request): RedirectResponse
    {
        $intrant = DB::transaction(function () use ($request) {
            $i = Intrant::create([
                'nom'            => $request->validated('nom'),
                'type'           => $request->validated('type'),
                'unite'          => $request->validated('unite'),
                'seuil_critique' => $request->validated('seuil_critique'),
                'actif'          => $request->boolean('actif', true),
            ]);

            return $i;
        });

        // Stock initial : mouvement de type `initial` dans une transaction séparée
        if ($request->filled('stock_initial') && bccomp($request->validated('stock_initial'), '0', 3) === 1) {
            $this->stocks->initial($intrant, $request->user(), $request->validated('stock_initial'), now()->toDateString());
        }

        AuditService::log(
            'intrant_cree',
            'Intrant',
            $intrant->id,
            ResultatAudit::Succes,
            ['nom' => $intrant->nom],
            $intrant->exploitation_id
        );

        return redirect()->route('intrants.index')
            ->with('status', __('messages.intrant.cree'));
    }

    public function show(Intrant $intrant): View
    {
        $this->authorize('view', $intrant);

        $mouvements = $intrant->mouvements()
            ->with('user')
            ->orderByDesc('date_mouvement')
            ->orderByDesc('id')
            ->paginate(20);

        return view('intrants.show', compact('intrant', 'mouvements'));
    }
}