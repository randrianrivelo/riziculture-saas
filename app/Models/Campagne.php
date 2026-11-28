<?php

namespace App\Models;

use App\Enums\StatutCampagne;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campagne extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'parcelle_id', 'variete_id', 'nom', 'date_debut', 'date_fin_prevue',
        'date_fin_reelle', 'statut', 'budget_eau_m3',
    ];

    protected $casts = [
        'date_debut'      => 'date',
        'date_fin_prevue' => 'date',
        'date_fin_reelle' => 'date',
        'statut'          => StatutCampagne::class,
        'budget_eau_m3'   => 'decimal:2',
    ];

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }

    public function variete(): BelongsTo
    {
        return $this->belongsTo(VarieteRiz::class, 'variete_id');
    }

    public function irrigations(): HasMany
    {
        return $this->hasMany(Irrigation::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }

    public function recoltes(): HasMany
    {
        return $this->hasMany(Recolte::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
    
}