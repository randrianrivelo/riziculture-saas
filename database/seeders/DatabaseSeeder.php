<?php

namespace Database\Seeders;

use App\Enums\EtatParcelle;
use App\Enums\Role;
use App\Models\Exploitation;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Administrateur de la plateforme (exploitation_id = null)
        User::factory()->administrateur()->create([
            'nom'      => 'Admin Plateforme',
            'email'    => 'admin@riziculture.mg',
            'password' => Hash::make('password123'),
        ]);

        // 2. Deux exploitations fictives en Analamanga
        $noms = [
            'DONNÉES DE DÉMONSTRATION — Rizières d\'Antananarivo',
            'DONNÉES DE DÉMONSTRATION — Rizières d\'Ambohidratrimo',
        ];

        foreach ($noms as $index => $nom) {
            $exploitation = Exploitation::create([
                'nom'           => $nom,
                'localisation'  => 'Analamanga',
                'latitude'      => -18.9 + ($index * 0.1),
                'longitude'     => 47.5 + ($index * 0.1),
                'superficie_ha' => 12.5 + $index,
                'statut'        => 'active',
            ]);

            // 1 responsable
            $responsable = new User();
            $responsable->nom             = 'Responsable ' . ($index + 1);
            $responsable->email           = 'responsable' . ($index + 1) . '@riziculture.mg';
            $responsable->password        = Hash::make('password123');
            $responsable->role            = Role::Responsable;
            $responsable->exploitation_id = $exploitation->id;
            $responsable->actif           = true;
            $responsable->save();

            // 2 techniciens
            for ($t = 1; $t <= 2; $t++) {
                $technicien = new User();
                $technicien->nom             = 'Technicien ' . ($index + 1) . '.' . $t;
                $technicien->email           = 'technicien' . ($index + 1) . '.' . $t . '@riziculture.mg';
                $technicien->password        = Hash::make('password123');
                $technicien->role            = Role::Technicien;
                $technicien->exploitation_id = $exploitation->id;
                $technicien->actif           = true;
                $technicien->save();
            }

            // 3 parcelles — exploitation_id passé explicitement (pas d'utilisateur connecté)
            for ($p = 1; $p <= 3; $p++) {
                Parcelle::create([
                    'exploitation_id' => $exploitation->id,
                    'code'            => 'P' . ($index + 1) . '-' . $p,
                    'nom'             => 'DONNÉES DE DÉMONSTRATION — Parcelle ' . ($index + 1) . '.' . $p,
                    'superficie_ha'   => 1.5 + $p,
                    'localisation'    => 'Analamanga',
                    'etat'            => EtatParcelle::Active,
                ]);
            }
        }
    }
}