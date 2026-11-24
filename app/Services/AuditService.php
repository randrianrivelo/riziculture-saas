<?php

namespace App\Services;

use App\Enums\ResultatAudit;
use App\Models\JournalAudit;
use Illuminate\Support\Facades\DB;

/**
 * Journal d'audit chaîné par HMAC-SHA256.
 *
 * RÈGLE ABSOLUE : ne JAMAIS appeler log() dans une transaction ouverte.
 * L'entrée ne serait pas visible par les autres avant le commit, et la
 * chaîne pourrait se couper. Dans les Services métier, appeler via
 * DB::afterCommit(fn () => AuditService::log(...)).
 *
 * Pourquoi un verrou nommé MySQL et pas lockForUpdate sur la dernière
 * entrée ? Pour la PREMIÈRE entrée d'une chaîne, il n'y a rien à
 * verrouiller : deux écritures simultanées partiraient toutes les deux
 * de 64 zéros et la chaîne se dupliquerait. GET_LOCK('audit_chain_<id>')
 * sérialise TOUTES les écritures de la chaîne, y compris la première.
 */
class AuditService
{
    public static function log(
        string $action,
        ?string $entiteType = null,
        ?int $entiteId = null,
        ResultatAudit $resultat = ResultatAudit::Succes,
        array $donnees = [],
        ?int $exploitationId = null
    ): JournalAudit {
        $chainKey  = $exploitationId !== null ? (string) $exploitationId : 'platform';
        $lockName  = 'audit_chain_' . $chainKey;
        $lockAcquired = false;

        try {
            // 1. Verrou nommé MySQL — sérialise la chaîne
            $lockAcquired = (int) DB::selectOne(
                'SELECT GET_LOCK(?, 10) AS l', [$lockName]
            )->l === 1;

            if (! $lockAcquired) {
                throw new \RuntimeException("Impossible d'obtenir le verrou d'audit : {$lockName}");
            }

            // 2. Lecture de la dernière empreinte de la chaîne
            $derniere = DB::table('journal_audit')
                ->when(
                    $exploitationId === null,
                    fn ($q) => $q->whereNull('exploitation_id'),
                    fn ($q) => $q->where('exploitation_id', $exploitationId)
                )
                ->orderByDesc('id')
                ->first();

            $empreintePrecedente = $derniere?->empreinte ?? str_repeat('0', 64);

            // 3. Horodatage seconde + JSON canonique (clés triées)
            $createdAt = now()->format('Y-m-d H:i:s');

            $payload = [
                'exploitation_id' => $exploitationId,
                'user_id'         => auth()->id(),
                'action'          => $action,
                'entite_type'     => $entiteType,
                'entite_id'       => $entiteId,
                'resultat'        => $resultat->value,
                'donnees'         => $donnees,
                'created_at'      => $createdAt,
            ];

            $canonical = json_encode(
                self::ksortRecursive($payload),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            // 4. HMAC-SHA256
            $empreinte = hash_hmac(
                'sha256',
                $empreintePrecedente . '|' . $canonical,
                config('audit.hmac_key')
            );

            // 5. Insertion (created_at écrasé pour précision seconde utilisée dans le HMAC)
            $entree = JournalAudit::create([
                'exploitation_id'      => $exploitationId,
                'user_id'              => auth()->id(),
                'action'               => $action,
                'entite_type'          => $entiteType,
                'entite_id'            => $entiteId,
                'resultat'             => $resultat,
                'donnees'              => $donnees,
                'empreinte_precedente' => $empreintePrecedente,
                'empreinte'            => $empreinte,
            ]);

            DB::table('journal_audit')
                ->where('id', $entree->id)
                ->update(['created_at' => $createdAt]);

            return $entree;
        } finally {
            if ($lockAcquired) {
                DB::selectOne('SELECT RELEASE_LOCK(?) AS r', [$lockName]);
            }
        }
    }

    private static function ksortRecursive(array $array): array
    {
        ksort($array);
        foreach ($array as $k => $v) {
            if (is_array($v)) {
                $array[$k] = self::ksortRecursive($v);
            }
        }
        return $array;
    }
}