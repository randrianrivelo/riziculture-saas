<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Recalcule chaque chaîne d'audit et détecte la première entrée invalide.
 */
class AuditChainVerifier
{
    /**
     * @return array{valide: bool, premiere_invalide: ?int, chaine: string}
     */
    public function verifier(?int $exploitationId = null): array
    {
        $chainName = $exploitationId !== null ? (string) $exploitationId : 'platform';

        $query = DB::table('journal_audit')->orderBy('id');
        if ($exploitationId === null) {
            $query->whereNull('exploitation_id');
        } else {
            $query->where('exploitation_id', $exploitationId);
        }

        $precedente       = str_repeat('0', 64);
        $premiereInvalide = null;

        foreach ($query->cursor() as $row) {
            $payload = [
                'exploitation_id' => $row->exploitation_id !== null ? (int) $row->exploitation_id : null,
                'user_id'         => $row->user_id !== null ? (int) $row->user_id : null,
                'action'          => $row->action,
                'entite_type'     => $row->entite_type,
                'entite_id'       => $row->entite_id !== null ? (int) $row->entite_id : null,
                'resultat'        => $row->resultat,
                'donnees'         => $row->donnees ? json_decode($row->donnees, true) : [],
                'created_at'      => $row->created_at,
            ];

            $canonical = json_encode(
                $this->ksortRecursive($payload),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            $attendue = hash_hmac(
                'sha256',
                $precedente . '|' . $canonical,
                config('audit.hmac_key')
            );

            if ($attendue !== $row->empreinte || $row->empreinte_precedente !== $precedente) {
                $premiereInvalide = (int) $row->id;
                break;
            }

            $precedente = $row->empreinte;
        }

        return [
            'valide'            => $premiereInvalide === null,
            'premiere_invalide' => $premiereInvalide,
            'chaine'            => $chainName,
        ];
    }

    private function ksortRecursive(array $array): array
    {
        ksort($array);
        foreach ($array as $k => $v) {
            if (is_array($v)) {
                $array[$k] = $this->ksortRecursive($v);
            }
        }
        return $array;
    }
}