<?php

namespace App\Models;

use App\Enums\TypeIntrant;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intrant extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'nom', 'type', 'unite', 'seuil_critique', 'actif',
    ];
    protected $casts = [
        'type'           => TypeIntrant::class,
        'stock_actuel'   => 'decimal:3',
        'seuil_critique' => 'decimal:3',
        'actif'          => 'boolean',
    ];

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }
}