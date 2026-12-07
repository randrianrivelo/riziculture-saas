<?php

namespace App\Models;

use App\Enums\StatutIncident;
use App\Enums\TypeIncident;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'campagne_id', 'declare_par', 'valide_par', 'type', 'gravite', 'description', 'date_incident',
        'statut', 'date_decision',
    ];
    protected $casts = [
        'type'          => TypeIncident::class,
        'statut'        => StatutIncident::class,
        'gravite'       => 'integer',
        'date_incident' => 'date',
        'date_decision' => 'datetime',
    ];

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function declarant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declare_par');
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}