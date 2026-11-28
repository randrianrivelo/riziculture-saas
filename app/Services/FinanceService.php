<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Enums\TypeTransaction;
use App\Events\DonneesExploitationModifiees;
use App\Models\TransactionFinanciere;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    public const CATEGORIES = [
        'intrants', 'main_oeuvre', 'transport', 'energie', 'traitement', 'vente_recolte', 'autre',
    ];

    public function enregistrer(User $user, array $donnees): TransactionFinanciere
    {
        $transaction = DB::transaction(function () use ($user, $donnees) {
            return TransactionFinanciere::create([
                'exploitation_id'     => $user->exploitation_id,
                'campagne_id'         => $donnees['campagne_id'] ?? null,
                'user_id'             => $user->id,
                'type'                => $donnees['type'],
                'categorie'           => $donnees['categorie'],
                'montant'             => $donnees['montant'],
                'note_confidentielle' => $donnees['note_confidentielle'] ?? null,
                'date_operation'      => $donnees['date_operation'],
            ]);
        });

        AuditService::log(
            'transaction_' . $donnees['type'],
            'TransactionFinanciere',
            $transaction->id,
            ResultatAudit::Succes,
            ['montant' => $donnees['montant'], 'categorie' => $donnees['categorie']],
            $transaction->exploitation_id
        );

        DonneesExploitationModifiees::dispatch($transaction->exploitation_id);

        return $transaction;
    }
}