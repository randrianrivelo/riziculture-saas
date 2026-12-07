<?php

namespace App\Models;

use App\Enums\SourceMeteo;
use App\Models\Concerns\BelongsToExploitation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeteoReleve extends Model
{
    use HasFactory, BelongsToExploitation;

    protected $table = 'meteo_releves';

    protected $fillable = [
        'date_releve', 'temperature_moy', 'pluie_mm', 'weather_code', 'source',
    ];

    protected $casts = [
        'date_releve'     => 'date',
        'temperature_moy' => 'decimal:2',
        'pluie_mm'        => 'decimal:2',
        'weather_code'    => 'integer',
        'source'          => SourceMeteo::class,
    ];
}