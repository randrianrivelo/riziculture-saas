<?php

return [
    'required'       => 'Ilaina ny :attribute.',
    'email'          => 'Tsy mety ny endrik\'ny :attribute.',
    'string'         => 'Tokony ho lahatsoratra ny :attribute.',
    'numeric'        => 'Tokony ho isa ny :attribute.',
    'integer'        => 'Tokony ho isa manontolo ny :attribute.',
    'date'           => 'Tsy mety ny daty :attribute.',
    'boolean'        => 'Tokony ho eny na tsia ny :attribute.',

    'gt' => [
        'numeric' => 'Tokony mihoatra ny :value ny :attribute.',
    ],
    'gte' => [
        'numeric' => 'Tokony mihoatra na mitovy amin\'ny :value ny :attribute.',
    ],
    'min' => [
        'numeric' => 'Tokony mihoatra na mitovy amin\'ny :min ny :attribute.',
        'string'  => 'Tokony ho :min tarehintsoratra farafahakeliny ny :attribute.',
    ],
    'max' => [
        'numeric' => 'Tsy tokony mihoatra ny :max ny :attribute.',
        'string'  => 'Tsy tokony mihoatra ny :max tarehintsoratra ny :attribute.',
    ],
    'unique'   => 'Efa misy ny :attribute voarakitra.',
    'exists'   => 'Tsy misy ny :attribute voafidy.',
    'after'    => 'Tokony ho aorian\'ny :date ny :attribute.',
    'before_or_equal' => 'Tokony ho alohan\'ny na mitovy amin\'ny :date ny :attribute.',
    'confirmed'=> 'Tsy mifanaraka ny fanamarinana :attribute.',

    'attributes' => [
        'email'                 => 'imailaka',
        'password'              => 'tenimiafina',
        'nom'                   => 'anarana',
        'telephone'             => 'finday',
        'code'                  => 'kaody',
        'superficie_ha'         => 'velarantany',
        'localisation'          => 'toerana',
        'cycle_jours'           => 'faharetana',
        'rendement_reference'   => 'vokatra',
        'source'                => 'loharano',
        'etape'                 => 'dingana',
        'jour_debut'            => 'andro fanombohana',
        'jour_fin'              => 'andro famaranana',
        'date_debut'            => 'daty fanombohana',
        'date_fin_prevue'       => 'daty famaranana efa nantenaina',
        'budget_eau_m3'         => 'tetibola rano',
        'parcelle_id'           => 'tany fambolena',
        'variete_id'            => 'karazana vary',
        'volume_m3'             => 'habetsaky ny rano',
        'date_irrigation'       => 'daty fampiasana rano',
        'observation'           => 'fanamarihana',
    ],
];