<?php

namespace App\Http\Controllers;

use App\Enums\TypeMouvement;
use App\Exceptions\StockInsuffisantException;
use App\Http\Requests\Stock\StoreMouvementRequest;
use App\Models\Campagne;
use App\Models\Intrant;
use App\Services\StockService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;

class MouvementStockController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private StockService $stocks)
    {
    }

    public function store(StoreMouvementRequest $request, Intrant $intrant): RedirectResponse
    {
        $type = TypeMouvement::from($request->validated('type'));

        // Consommation : technicien et responsable ; autres : responsable seulement
        if ($type === TypeMouvement::Consommation) {
            $this->authorize('consommer', $intrant);
        } else {
            $this->authorize('update', $intrant);
        }

        try {
            match ($type) {
                TypeMouvement::Entree       => $this->stocks->entree($intrant, $request->user(), $request->validated('quantite'), $request->validated('date_mouvement'), $request->validated('motif')),
                TypeMouvement::Sortie       => $this->stocks->sortie($intrant, $request->user(), $request->validated('quantite'), $request->validated('date_mouvement'), $request->validated('motif')),
                TypeMouvement::Ajustement   => $this->stocks->ajustement($intrant, $request->user(), $request->validated('quantite'), $request->validated('date_mouvement'), $request->validated('motif')),
                TypeMouvement::Consommation => $this->stocks->consommation(
                    $intrant,
                    Campagne::findOrFail($request->validated('campagne_id')),
                    $request->user(),
                    $request->validated('quantite'),
                    $request->validated('date_mouvement'),
                    $request->validated('motif')
                ),
                TypeMouvement::Initial      => throw new \InvalidArgumentException('Le mouvement initial se fait à la création de l\'intrant.'),
            };
        } catch (StockInsuffisantException $e) {
            return back()->withInput()->withErrors(['quantite' => $e->getMessage()]);
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['quantite' => $e->getMessage()]);
        }

        return redirect()->route('intrants.show', $intrant)
            ->with('status', __('messages.stock.mouvement_enregistre'));
    }
}