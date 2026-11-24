<?php

namespace App\Models;

use App\Enums\EtatParcelle;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcelle extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'code', 'nom', 'superficie_ha', 'localisation', 'etat',
    ];

    protected $casts = [
        'superficie_ha' => 'decimal:2',
        'etat'          => EtatParcelle::class,
    ];

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function campagnes(): HasMany
    {
        return $this->hasMany(Campagne::class);
    }
}