<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Enums\StatutCampagne;
use App\Exceptions\BudgetEauDepasseException;
use App\Models\Campagne;
use App\Models\Irrigation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Enregistrement d'une irrigation sous contrainte de budget d'eau.
 *
 * Scénario de concurrence évité :
 *   Deux techniciens saisissent en même temps les derniers mètres cubes.
 *   Sans verrou, les deux lisent le même reste et les deux saisies passent.
 *   Avec lockForUpdate sur la campagne, la seconde attend, relit la somme
 *   à jour et échoue avec BudgetEauDepasseException.
 */
class IrrigationService
{
    /**
     * @throws BudgetEauDepasseException
     */
    public function enregistrer(
        Campagne $campagne,
        string $volume,
        string $date,
        User $user,
        ?string $observation = null
    ): Irrigation {
        $irrigation = DB::transaction(function () use ($campagne, $volume, $date, $user, $observation) {
            // 1. Verrouiller la campagne (ressource limitée = budget d'eau)
            $verrouillee = Campagne::whereKey($campagne->id)->lockForUpdate()->firstOrFail();

            // 2. Vérifier que la campagne est active
            if ($verrouillee->statut !== StatutCampagne::Active) {
                throw new \InvalidArgumentException(__('messages.irrigation.campagne_inactive'));
            }

            // 3. Somme des irrigations existantes (SQL, jamais de float)
            $sommeExistante = (string) $verrouillee->irrigations()->sum('volume_m3');
            $budget         = (string) $verrouillee->budget_eau_m3;

            // 4. Vérifier que somme + volume ne dépasse pas le budget
            $nouvelleSomme = bcadd($sommeExistante, $volume, 2);

            if (bccomp($nouvelleSomme, $budget, 2) === 1) {
                $restant = bcsub($budget, $sommeExistante, 2);
                throw new BudgetEauDepasseException($restant);
            }

            // 5. Créer l'irrigation
            return Irrigation::create([
                'campagne_id'     => $verrouillee->id,
                'user_id'         => $user->id,
                'volume_m3'       => $volume,
                'date_irrigation' => $date,
                'observation'     => $observation,
            ]);
        });

        // Audit APRÈS le commit
        AuditService::log(
            'irrigation_enregistree',
            'Irrigation',
            $irrigation->id,
            ResultatAudit::Succes,
            ['campagne_id' => $campagne->id, 'volume_m3' => $volume],
            $campagne->exploitation_id
        );

        return $irrigation;
    }
}