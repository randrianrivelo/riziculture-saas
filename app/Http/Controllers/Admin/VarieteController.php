<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ResultatAudit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVarieteRequest;
use App\Http\Requests\Admin\UpdateVarieteRequest;
use App\Models\VarieteRiz;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VarieteController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $varietes = VarieteRiz::when($search, fn ($query, $value) => $query->where('nom', 'like', "%{$value}%"))
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        return view('admin.varietes.index', compact('varietes', 'search'));
    }

    public function create(): View
    {
        return view('admin.varietes.create');
    }

    public function store(StoreVarieteRequest $request): RedirectResponse
    {
        $variete = VarieteRiz::create($request->validated());

        AuditService::log(
            'variete_creee',
            'VarieteRiz',
            $variete->id,
            ResultatAudit::Succes,
            ['nom' => $variete->nom],
            null // référentiel global = chaîne plateforme
        );

        return redirect()->route('admin.varietes.index')
            ->with('status', __('messages.variete.creee'));
    }

    public function edit(VarieteRiz $variete): View
    {
        return view('admin.varietes.edit', compact('variete'));
    }

    public function update(UpdateVarieteRequest $request, VarieteRiz $variete): RedirectResponse
    {
        $variete->update($request->validated());

        AuditService::log(
            'variete_modifiee',
            'VarieteRiz',
            $variete->id,
            ResultatAudit::Succes,
            ['nom' => $variete->nom],
            null
        );

        return redirect()->route('admin.varietes.index')
            ->with('status', __('messages.variete.modifiee'));
    }

    /**
     * Archivage à la place de la suppression.
     * Une variété liée à une campagne ne peut pas être supprimée.
     */
    public function archiver(VarieteRiz $variete): RedirectResponse
    {
        if ($variete->campagnes()->exists()) {
            return back()->withErrors([
                'archive' => __('messages.variete.suppression_impossible'),
            ]);
        }

        $variete->archive = true;
        $variete->save();

        AuditService::log(
            'variete_archivee',
            'VarieteRiz',
            $variete->id,
            ResultatAudit::Succes,
            [],
            null
        );

        return redirect()->route('admin.varietes.index')
            ->with('status', __('messages.variete.archivee'));
    }
}
