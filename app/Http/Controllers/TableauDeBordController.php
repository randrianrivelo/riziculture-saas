<?php

namespace App\Http\Controllers;

use App\Services\MeteoService;
use App\Services\TableauDeBordService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function __construct(
        private TableauDeBordService $tableau,
        private MeteoService $meteo
    ) {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // Administrateur : pas de stats métier, juste la vue admin
        if ($user->role?->value === 'administrateur') {
            return view('tableau-de-bord');
        }

        $stats = $this->tableau->pourExploitation($user->exploitation_id);

        $meteo = null;
        if ($user->exploitation) {
            $meteo = $this->meteo->pourExploitation($user->exploitation);
        }

        return view('tableau-de-bord', compact('stats', 'meteo'));
    }
}