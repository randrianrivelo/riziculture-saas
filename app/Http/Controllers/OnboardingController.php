<?php

namespace App\Http\Controllers;

use App\Models\Exploitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(): View
    {
        if (auth()->user()->exploitation_id) {
            return redirect()->route('tableau-de-bord');
        }
        return view('onboarding');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'localisation' => ['required', 'string', 'max:255'],
            'superficie_ha' => ['required', 'numeric', 'min:0.1'],
        ]);

        DB::transaction(function () use ($data) {
            $exploitation = Exploitation::create([
                'nom' => $data['nom'],
                'localisation' => $data['localisation'],
                'superficie_ha' => $data['superficie_ha'],
                'statut' => 'active',
            ]);

            $user = auth()->user();
            $user->exploitation_id = $exploitation->id;
            $user->save();
        });

        return redirect()->route('tableau-de-bord')
            ->with('status', 'Ny toeram-pambolenao dia voarakitra soa aman-tsara.');
    }
}