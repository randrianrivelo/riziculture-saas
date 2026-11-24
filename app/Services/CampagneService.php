<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Enums\StatutCampagne;
use App\Exceptions\CampagneActiveExistanteException;
use App\Models\Campagne;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Service métier des campagnes.
 *
 * Règle critique : UNE SEULE campagne active par parcelle.
 * - Vérification dans le Service (transaction + lockForUpdate sur la parcelle)
 * - Filet de sécurité en base : index UNIQUE sur parcelle_active_id
 *   (colonne générée stockée = IF(statut='active', parcelle_id, NULL))
 * - Si MySQL renvoie l'erreur 1062 (doublon), on la transforme en exception métier.
 */
class CampagneService
{
    /**
     * @throws CampagneActiveExistanteException
     */
    public function creer(array $donnees): Campagne
    {
        try {
            $campagne = DB::transaction(function () use ($donnees) {
                // 1. Verrouiller la parcelle pour sérialiser les créations concurrentes
                $parcelle = DB::table('parcelles')
                    ->where('id', $donnees['parcelle_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $parcelle) {
                    throw new \InvalidArgumentException(__('messages.campagne.parcelle_invalide'));
                }

                // 2. Vérifier qu'aucune campagne active n'existe déjà
                $active = Campagne::where('parcelle_id', $donnees['parcelle_id'])
                    ->where('statut', StatutCampagne::Active->value)
                    ->exists();

                if ($active) {
                    throw new CampagneActiveExistanteException();
                }

                // 3. Créer la campagne
                return Campagne::create([
                    'parcelle_id'     => $donnees['parcelle_id'],
                    'variete_id'      => $donnees['variete_id'],
                    'nom'             => $donnees['nom'],
                    'date_debut'      => $donnees['date_debut'],
                    'date_fin_prevue' => $donnees['date_fin_prevue'],
                    'statut'          => StatutCampagne::Active,
                    'budget_eau_m3'   => $donnees['budget_eau_m3'],
                ]);
            });
        } catch (QueryException $e) {
            // Filet de sécurité : MySQL 1062 sur parcelle_active_id
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
                throw new CampagneActiveExistanteException();
            }
            throw $e;
        }

        // Audit APRÈS le commit (règle absolue)
        AuditService::log(
            'campagne_creee',
            'Campagne',
            $campagne->id,
            ResultatAudit::Succes,
            ['nom' => $campagne->nom, 'parcelle_id' => $campagne->parcelle_id],
            $campagne->exploitation_id
        );

        return $campagne;
    }

    public function cloturer(Campagne $campagne): Campagne
    {
        if ($campagne->statut !== StatutCampagne::Active) {
            throw new \InvalidArgumentException(__('messages.campagne.deja_cloturee'));
        }

        DB::transaction(function () use ($campagne) {
            $campagne->statut          = StatutCampagne::Terminee;
            $campagne->date_fin_reelle = now()->toDateString();
            $campagne->save();
        });

        AuditService::log(
            'campagne_cloturee',
            'Campagne',
            $campagne->id,
            ResultatAudit::Succes,
            ['nom' => $campagne->nom],
            $campagne->exploitation_id
        );

        return $campagne;
    }
}