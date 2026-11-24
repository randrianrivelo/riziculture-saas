<?php

namespace App\Models;

use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activite extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $fillable = [
        'exploitation_id', 'campagne_id', 'user_id', 'type', 'description', 'cout', 'date_activite',
    ];
    protected $casts = [
        'cout'          => 'decimal:2',
        'date_activite' => 'date',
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