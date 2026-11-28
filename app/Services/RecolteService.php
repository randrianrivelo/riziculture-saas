<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Events\DonneesExploitationModifiees;
use App\Models\Campagne;
use App\Models\Recolte;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RecolteService
{
    public function enregistrer(Campagne $campagne, User $user, array $donnees): Recolte
    {
        $recolte = DB::transaction(function () use ($campagne, $user, $donnees) {
            $verrouillee = Campagne::whereKey($campagne->id)->lockForUpdate()->firstOrFail();

            if ($verrouillee->statut->value !== 'active') {
                throw new \InvalidArgumentException(__('messages.recolte.campagne_inactive'));
            }

            return Recolte::create([
                'exploitation_id' => $verrouillee->exploitation_id,
                'campagne_id'     => $verrouillee->id,
                'user_id'         => $user->id,
                'quantite_kg'     => $donnees['quantite_kg'],
                'date_recolte'    => $donnees['date_recolte'],
                'qualite'         => $donnees['qualite'] ?? null,
            ]);
        });

        AuditService::log(
            'recolte_enregistree',
            'Recolte',
            $recolte->id,
            ResultatAudit::Succes,
            ['campagne_id' => $campagne->id, 'quantite_kg' => $donnees['quantite_kg']],
            $recolte->exploitation_id
        );

        DonneesExploitationModifiees::dispatch($recolte->exploitation_id);

        return $recolte;
    }
}