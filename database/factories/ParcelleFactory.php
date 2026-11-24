<?php

namespace Database\Factories;

use App\Enums\EtatParcelle;
use App\Models\Parcelle;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParcelleFactory extends Factory
{
    protected $model = Parcelle::class;

    public function definition(): array
    {
        return [
            'code'          => 'P-' . fake()->unique()->numberBetween(1000, 9999),
            'nom'           => 'DONNÉES DE DÉMONSTRATION — Parcelle ' . fake()->word(),
            'superficie_ha' => fake()->randomFloat(2, 0.5, 10),
            'localisation'  => 'Analamanga',
            'etat'          => EtatParcelle::Active,
        ];
    }
}