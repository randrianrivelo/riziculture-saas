<?php

namespace App\Models;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediction extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id',
        'campagne_id',
        'valeur',
        'borne_basse',
        'borne_haute',
        'version_modele',
        'nb_campagnes',
        'incidents_integres',
        'lambda',
        'metriques',
    ];

    protected $casts = [
        'valeur'             => 'decimal:2',
        'borne_basse'        => 'decimal:2',
        'borne_haute'        => 'decimal:2',
        'nb_campagnes'       => 'integer',
        'incidents_integres' => 'boolean',
        'lambda'             => 'decimal:4',
        'metriques'          => 'array',
    ];

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }
}