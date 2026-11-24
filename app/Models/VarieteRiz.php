<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarieteRiz extends Model
{
    use HasFactory;

    protected $table = 'varietes_riz';

    protected $fillable = [
        'nom', 'cycle_jours', 'rendement_reference', 'source', 'archive',
    ];

    protected $casts = [
        'cycle_jours'         => 'integer',
        'rendement_reference' => 'decimal:2',
        'archive'             => 'boolean',
    ];

    public function calendriers(): HasMany
    {
        return $this->hasMany(CalendrierCultural::class, 'variete_id');
    }
    public function campagnes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Campagne::class, 'variete_id');
    }
}