<?php

namespace App\Services;

use App\Models\Exploitation;
use App\Models\MeteoReleve;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MeteoService
{
    public function pourExploitation(Exploitation $exploitation): ?MeteoReleve
    {
        if ($exploitation->latitude === null || $exploitation->longitude === null) {
            return null;
        }

        $aujourdhui = now()->toDateString();

        // On regarde si on a déjà un relevé AUJOURD'HUI, mais on force l'API si le précédent était "secours"
        $existant = MeteoReleve::where('exploitation_id', $exploitation->id)
            ->where('date_releve', $aujourdhui)
            ->first();

        // Si on a déjà un relevé API aujourd'hui, on le garde
        if ($existant && $existant->source->value === 'api') {
            return $existant;
        }

        // Sinon on tente l'API
        $donnees = $this->appelerApi($exploitation);

        // Si l'API échoue, on bascule sur le secours
        if ($donnees === null) {
            $donnees = [
                'temperature_moy' => 24.00,
                'pluie_mm'        => 0.00,
                'weather_code'    => 0,
                'source'          => 'secours',
            ];
        }

        // Si on avait un ancien relevé, on le met à jour, sinon on le crée
        if ($existant) {
            $existant->update($donnees);
            return $existant;
        }

        return MeteoReleve::create([
            'exploitation_id' => $exploitation->id,
            'date_releve'     => $aujourdhui,
            'temperature_moy' => $donnees['temperature_moy'],
            'pluie_mm'        => $donnees['pluie_mm'],
            'weather_code'    => $donnees['weather_code'],
            'source'          => $donnees['source'],
        ]);
    }

    private function appelerApi(Exploitation $exploitation): ?array
    {
        try {
            // withoutVerifying() contourne les erreurs SSL sur XAMPP local
            $response = Http::withoutVerifying()->timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude'  => (float) $exploitation->latitude,
                'longitude' => (float) $exploitation->longitude,
                'current'   => 'temperature_2m,precipitation,weather_code',
                'timezone'  => 'Indian/Antananarivo',
            ]);

            if (! $response->successful()) {
                Log::warning('Open-Meteo a échoué : Status ' . $response->status());
                return null;
            }

            $json = $response->json();
            $current = $json['current'] ?? null;

            if (! $current) {
                return null;
            }

            return [
                'temperature_moy' => $current['temperature_2m'] ?? null,
                'pluie_mm'        => $current['precipitation'] ?? 0,
                'weather_code'    => $current['weather_code'] ?? 0,
                'source'          => 'api',
            ];
        } catch (\Throwable $e) {
            Log::warning('Open-Meteo API échec : ' . $e->getMessage());
            return null;
        }
    }
}