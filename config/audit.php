<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Clé HMAC du journal d'audit
    |--------------------------------------------------------------------------
    | Cette clé sert à chaîner les empreintes du journal d'audit par HMAC-SHA256.
    | Elle ne doit JAMAIS être versionnée ni exposée. Génération :
    |   php -r "echo bin2hex(random_bytes(32));"
    */
    'hmac_key' => env('AUDIT_HMAC_KEY', ''),
];