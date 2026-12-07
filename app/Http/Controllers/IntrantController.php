<?php

namespace App\Http\Controllers;

use App\Http\Requests\Stock\StoreIntrantRequest;
use App\Models\Intrant;
use App\Services\StockService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Enums\ResultatAudit;
use App\Services\AuditService;

class IntrantController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private StockService $stocks) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Intrant::class);
        
        $search = $request->input('search');

        $intrants = Intrant::when($search, function ($query, $search) {
                return $query->where('nom', 'like', "%{$search}%");
            })
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        // Stats
        $stats = [
            'total' => Intrant::count(),
            'critiques' => Intrant::whereColumn('stock_actuel', '<=', 'seuil_critique')->count(),
        ];

        return view('intrants.index', compact('intrants', 'search', 'stats'));
    }

    public function create(): View
    {
        $this->authorize('create', Intrant::class);
        return view('intrants.create');
    }

    public function store(StoreIntrantRequest $request): RedirectResponse
    {
        $intrant = DB::transaction(function () use ($request) {
            return Intrant::create([
                'nom'            => $request->validated('nom'),
                'type'           => $request->validated('type'),
                'unite'          => $request->validated('unite'),
                'seuil_critique' => $request->validated('seuil_critique'),
                'actif'          => $request->boolean('actif', true),
            ]);
        });

        if ($request->filled('stock_initial') && bccomp($request->validated('stock_initial'), '0', 3) === 1) {
            $this->stocks->initial($intrant, $request->user(), $request->validated('stock_initial'), now()->toDateString());
        }

        AuditService::log('intrant_cree', 'Intrant', $intrant->id, ResultatAudit::Succes, ['nom' => $intrant->nom], $intrant->exploitation_id);

        return redirect()->route('intrants.index')->with('status', __('messages.intrant.cree'));
    }

    public function show(Intrant $intrant): View
    {
        $this->authorize('view', $intrant);
        $mouvements = $intrant->mouvements()->with('user')->orderByDesc('date_mouvement')->orderByDesc('id')->paginate(20);
        return view('intrants.show', compact('intrant', 'mouvements'));
    }
}