<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Enums\TypeMouvement;
use App\Events\DonneesExploitationModifiees;
use App\Events\StockCritical;
use App\Exceptions\StockInsuffisantException;
use App\Models\Campagne;
use App\Models\Intrant;
use App\Models\MouvementStock;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Service métier des stocks.
 *
 * Règles critiques :
 * - stock_actuel n'est JAMAIS modifié directement : il change uniquement par les mouvements.
 * - Aucun stock négatif : on vérifie dans la transaction avec bcadd/bcsub.
 * - Verrou lockForUpdate sur l'intrant : deux consommations simultanées des
 *   derniers sacs → une seule réussit, la seconde attend et échoue.
 * - MouvementStock est immuable (updating/deleting lèvent une exception).
 * - Les mouvements sont tracés par le champ `sens` (1 = entrée, -1 = sortie).
 */
class StockService
{
    public function entree(Intrant $intrant, User $user, string $quantite, string $date, ?string $motif = null): MouvementStock
    {
        return $this->mouvementer($intrant, $user, TypeMouvement::Entree, $quantite, 1, $date, $motif, null);
    }

    public function sortie(Intrant $intrant, User $user, string $quantite, string $date, ?string $motif = null): MouvementStock
    {
        return $this->mouvementer($intrant, $user, TypeMouvement::Sortie, $quantite, -1, $date, $motif, null);
    }

    public function ajustement(Intrant $intrant, User $user, string $quantite, string $date, ?string $motif = null): MouvementStock
    {
        // Ajustement positif ou négatif : le sens est déduit du signe de la quantité
        $sens = bccomp($quantite, '0', 3) >= 0 ? 1 : -1;
        $quantiteAbsolue = $sens === 1 ? $quantite : bcsub('0', $quantite, 3);

        return $this->mouvementer($intrant, $user, TypeMouvement::Ajustement, $quantiteAbsolue, $sens, $date, $motif, null);
    }

    public function consommation(Intrant $intrant, Campagne $campagne, User $user, string $quantite, string $date, ?string $motif = null): MouvementStock
    {
        // La campagne doit appartenir à l'exploitation et être active
        $campagneVerrouillee = DB::table('campagnes')
            ->where('id', $campagne->id)
            ->where('exploitation_id', $intrant->exploitation_id)
            ->where('statut', 'active')
            ->first();

        if (! $campagneVerrouillee) {
            throw new \InvalidArgumentException(__('messages.stock.campagne_invalide'));
        }

        return $this->mouvementer($intrant, $user, TypeMouvement::Consommation, $quantite, -1, $date, $motif, $campagne->id);
    }

    public function initial(Intrant $intrant, User $user, string $quantite, string $date): MouvementStock
    {
        return $this->mouvementer($intrant, $user, TypeMouvement::Initial, $quantite, 1, $date, __('messages.stock.motif_initial'), null);
    }

    /**
     * Algorithme commun à tous les mouvements.
     */
    private function mouvementer(
        Intrant $intrant,
        User $user,
        TypeMouvement $type,
        string $quantite,
        int $sens,
        string $date,
        ?string $motif,
        ?int $campagneId
    ): MouvementStock {
        $mouvement = DB::transaction(function () use ($intrant, $user, $type, $quantite, $sens, $date, $motif, $campagneId) {
            // 1. Verrouiller l'intrant
            $verrouille = Intrant::whereKey($intrant->id)->lockForUpdate()->firstOrFail();

            // 2. Calculer le nouveau stock (bcmath, jamais de float)
            $stockActuel = (string) $verrouille->stock_actuel;
            $delta       = bcmul($quantite, (string) $sens, 3);
            $nouveau     = bcadd($stockActuel, $delta, 3);

            if (bccomp($nouveau, '0', 3) === -1) {
                throw new StockInsuffisantException($stockActuel);
            }

            // 3. Créer le mouvement
            $mouvement = MouvementStock::create([
                'exploitation_id' => $verrouille->exploitation_id,
                'intrant_id'      => $verrouille->id,
                'campagne_id'     => $campagneId,
                'user_id'         => $user->id,
                'type'            => $type,
                'sens'            => $sens,
                'quantite'        => $quantite,
                'motif'           => $motif,
                'date_mouvement'  => $date,
            ]);

            // 4. Mettre à jour le stock
            $verrouille->stock_actuel = $nouveau;
            $verrouille->save();

            return [$mouvement, $verrouille, $stockActuel, $nouveau];
        });

        [$mouvement, $intrantFrais, $ancienStock, $nouveauStock] = $mouvement;

        // Audit APRÈS le commit
        AuditService::log(
            'mouvement_stock_' . $type->value,
            'MouvementStock',
            $mouvement->id,
            ResultatAudit::Succes,
            ['intrant_id' => $intrant->id, 'quantite' => $quantite, 'sens' => $sens],
            $mouvement->exploitation_id
        );

        // Événement de modification (pour invalider le cache au Sprint 4)
        DonneesExploitationModifiees::dispatch($mouvement->exploitation_id);

        // Détection du franchissement du seuil critique (à la baisse)
        $seuil = (string) $intrantFrais->seuil_critique;
        if (bccomp($ancienStock, $seuil, 3) === 1 && bccomp($nouveauStock, $seuil, 3) <= 0) {
            StockCritical::dispatch($intrantFrais);
        }

        return $mouvement;
    }
}