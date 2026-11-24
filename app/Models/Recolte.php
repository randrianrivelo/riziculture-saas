<?php

namespace App\Models;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recolte extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'campagne_id', 'user_id', 'quantite_kg', 'date_recolte', 'qualite',
    ];

    protected $casts = [
        'quantite_kg'  => 'decimal:2',
        'date_recolte' => 'date',
    ];

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}