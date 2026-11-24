<?php

namespace App\Console\Commands;

use App\Models\Exploitation;
use App\Services\AuditChainVerifier;
use Illuminate\Console\Command;

class AuditVerifyCommand extends Command
{
    protected $signature = 'audit:verify {--exploitation= : ID de l\'exploitation (laisser vide = toutes)}';
    protected $description = 'Vérifie l\'intégrité des chaînes du journal d\'audit';

    public function handle(AuditChainVerifier $verifier): int
    {
        $option = $this->option('exploitation');

        if ($option !== null) {
            $resultats = [$verifier->verifier((int) $option)];
        } else {
            // Chaîne plateforme (exploitation_id NULL) + une par exploitation existante
            $resultats = [$verifier->verifier(null)];
            foreach (Exploitation::pluck('id')->all() as $id) {
                $resultats[] = $verifier->verifier((int) $id);
            }
        }

        $code = 0;
        foreach ($resultats as $r) {
            if ($r['valide']) {
                $this->info("Chaîne {$r['chaine']} : OK");
            } else {
                $this->error("Chaîne {$r['chaine']} : INVALIDE à l'entrée #{$r['premiere_invalide']}");
                $code = 1;
            }
        }

        return $code;
    }
}