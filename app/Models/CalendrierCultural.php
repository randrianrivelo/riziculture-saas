<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendrierCultural extends Model
{
    use HasFactory;

    protected $table = 'calendriers_culturaux';

    protected $fillable = [
        'variete_id', 'etape', 'jour_debut', 'jour_fin',
    ];

    protected $casts = [
        'jour_debut' => 'integer',
        'jour_fin'   => 'integer',
    ];

    public function variete(): BelongsTo
    {
        return $this->belongsTo(VarieteRiz::class, 'variete_id');
    }
}