<?php

namespace App\Services;

use App\Models\Exploitation;
use App\Models\MeteoReleve;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Récupère la météo du jour pour une exploitation.
 *
 * API : Open-Meteo (gratuite, sans clé). Endpoint :
 * https://api.open-meteo.com/v1/forecast?latitude=...&longitude=...&current=temperature_2m,precipitation
 *
 * En cas d'échec (réseau, timeout), on bascule sur des données de secours
 * marquées `source = secours` (DONNÉES DE DÉMONSTRATION).
 */
class MeteoService
{
    public function pourExploitation(Exploitation $exploitation): ?MeteoReleve
    {
        if ($exploitation->latitude === null || $exploitation->longitude === null) {
            return null;
        }

        $aujourdhui = now()->toDateString();

        // 1. Relevé déjà en cache en base ?
        $existant = MeteoReleve::where('exploitation_id', $exploitation->id)
            ->where('date_releve', $aujourdhui)
            ->first();

        if ($existant) {
            return $existant;
        }

        // 2. Appel API Open-Meteo
        $donnees = $this->appelerApi($exploitation);

        // 3. Fallback si l'API échoue
        if ($donnees === null) {
            $donnees = [
                'temperature_moy' => 24.00,
                'pluie_mm'        => 0.00,
                'source'          => 'secours',
            ];
        }

        return MeteoReleve::create([
            'exploitation_id' => $exploitation->id,
            'date_releve'     => $aujourdhui,
            'temperature_moy' => $donnees['temperature_moy'],
            'pluie_mm'        => $donnees['pluie_mm'],
            'source'          => $donnees['source'],
        ]);
    }

    private function appelerApi(Exploitation $exploitation): ?array
    {
        try {
            $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude'  => (float) $exploitation->latitude,
                'longitude' => (float) $exploitation->longitude,
                'current'   => 'temperature_2m,precipitation',
                'timezone'  => 'Indian/Antananarivo',
            ]);

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();
            $current = $json['current'] ?? null;

            if (! $current) {
                return null;
            }

            return [
                'temperature_moy' => $current['temperature_2m'] ?? null,
                'pluie_mm'        => $current['precipitation'] ?? null,
                'source'          => 'api',
            ];
        } catch (\Throwable $e) {
            Log::warning('Open-Meteo API échec : ' . $e->getMessage());
            return null;
        }
    }
}