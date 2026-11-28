<?php

namespace App\Models;

use App\Enums\TypeMouvement;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class MouvementStock extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $table = 'mouvements_stock';

    public $timestamps = false;

    protected $fillable = [
        'exploitation_id', 'intrant_id', 'campagne_id', 'user_id', 'type', 'sens', 'quantite', 'motif', 'date_mouvement',
    ];

    protected $casts = [
        'type'           => TypeMouvement::class,
        'quantite'       => 'decimal:3',
        'sens'           => 'integer',
        'date_mouvement' => 'date',
        'created_at'     => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Un mouvement de stock est immuable.'));
        static::deleting(fn () => throw new LogicException('Un mouvement de stock est immuable.'));
    }

    public function intrant(): BelongsTo
    {
        return $this->belongsTo(Intrant::class);
    }

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}