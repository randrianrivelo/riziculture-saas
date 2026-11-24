<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom', 'email', 'password', 'telephone', 'actif',
        // role et exploitation_id NE SONT PAS fillable (imposés côté serveur)
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'password'  => 'hashed',
        'telephone' => 'encrypted',
        'role'      => Role::class,
        'actif'     => 'boolean',
    ];

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function irrigations(): HasMany
    {
        return $this->hasMany(Irrigation::class);
    }
}