<?php

namespace App\Models;

use App\Enums\ResultatAudit;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class JournalAudit extends Model
{
    protected $table = 'journal_audit';

    public $timestamps = false;
    public const UPDATED_AT = null;

    protected $fillable = [
        'exploitation_id', 'user_id', 'action', 'entite_type', 'entite_id',
        'resultat', 'donnees', 'empreinte_precedente', 'empreinte',
    ];

    protected $casts = [
        'resultat'   => ResultatAudit::class,
        'donnees'    => 'array',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Le journal d\'audit est immuable.'));
        static::deleting(fn () => throw new LogicException('Le journal d\'audit est immuable.'));
    }
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}