<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ResultatAudit;
use App\Http\Controllers\Controller;
use App\Models\CalendrierCultural;
use App\Models\VarieteRiz;
use App\Services\AuditService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendrierCulturalController extends Controller
{
    use AuthorizesRequests;

    public function index(VarieteRiz $variete): View
    {
        $this->authorize('view', $variete);
        $etapes = $variete->calendriers()->orderBy('jour_debut')->get();
        return view('admin.varietes.calendriers.index', compact('variete', 'etapes'));
    }

    public function store(Request $request, VarieteRiz $variete): RedirectResponse
    {
        $this->authorize('update', $variete);

        $data = $request->validate([
            'etape'      => ['required', 'string', 'max:100'],
            'jour_debut' => ['required', 'integer', 'min:0', 'max:400'],
            'jour_fin'   => ['required', 'integer', 'min:0', 'max:400', 'gte:jour_debut'],
        ]);

        $data['variete_id'] = $variete->id;
        CalendrierCultural::create($data);

        AuditService::log(
            'calendrier_ajoute',
            'VarieteRiz',
            $variete->id,
            ResultatAudit::Succes,
            ['etape' => $data['etape']],
            null
        );

        return redirect()->route('admin.varietes.calendriers.index', $variete)
            ->with('status', __('messages.calendrier.ajoute'));
    }

    public function destroy(VarieteRiz $variete, CalendrierCultural $calendrier): RedirectResponse
    {
        $this->authorize('update', $variete);

        $calendrier->delete();

        return redirect()->route('admin.varietes.calendriers.index', $variete)
            ->with('status', __('messages.calendrier.supprime'));
    }
}