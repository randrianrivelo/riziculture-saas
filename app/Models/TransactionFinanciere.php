<?php

namespace App\Models;

use App\Enums\TypeTransaction;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionFinanciere extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $table = 'transactions_financieres';

    protected $fillable = [
        'exploitation_id', 'campagne_id', 'user_id', 'type', 'categorie', 'montant',
        'note_confidentielle', 'date_operation',
    ];
    protected $casts = [
        'type'                => TypeTransaction::class,
        'montant'             => 'decimal:2',
        'note_confidentielle' => 'encrypted',
        'date_operation'      => 'date',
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