<?php

namespace Database\Seeders;

use App\Enums\EtatParcelle;
use App\Enums\Role;
use App\Enums\StatutCampagne;
use App\Enums\StatutIncident;
use App\Enums\TypeIncident;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Incident;
use App\Models\Irrigation;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\VarieteRiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. Administrateur de la plateforme (exploitation_id = null)
        // ============================================================
        User::factory()->administrateur()->create([
            'nom'      => 'Admin Plateforme',
            'email'    => 'admin@riziculture.mg',
            'password' => Hash::make('password123'),
        ]);

        // ============================================================
        // 2. Référentiel des variétés — DONNÉES DE DÉMONSTRATION
        // ============================================================
        $varietes = [
            ['nom' => 'X265', 'cycle_jours' => 120, 'rendement_reference' => 4.50],
            ['nom' => 'FOFIFA 160', 'cycle_jours' => 130, 'rendement_reference' => 5.20],
            ['nom' => 'Makalioka 34', 'cycle_jours' => 110, 'rendement_reference' => 3.80],
        ];

        foreach ($varietes as $v) {
            VarieteRiz::create([
                'nom'                 => $v['nom'],
                'cycle_jours'         => $v['cycle_jours'],
                'rendement_reference' => $v['rendement_reference'],
                'source'              => 'DONNÉES DE DÉMONSTRATION À VÉRIFIER',
                'archive'             => false,
            ]);
        }

        // ============================================================
        // 3. Deux exploitations fictives en Analamanga
        // ============================================================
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
            $techniciens = [];
            for ($t = 1; $t <= 2; $t++) {
                $technicien = new User();
                $technicien->nom             = 'Technicien ' . ($index + 1) . '.' . $t;
                $technicien->email           = 'technicien' . ($index + 1) . '.' . $t . '@riziculture.mg';
                $technicien->password        = Hash::make('password123');
                $technicien->role            = Role::Technicien;
                $technicien->exploitation_id = $exploitation->id;
                $technicien->actif           = true;
                $technicien->save();
                $techniciens[] = $technicien;
            }

            // 3 parcelles
            $parcelles = [];
            for ($p = 1; $p <= 3; $p++) {
                $parcelles[] = Parcelle::create([
                    'exploitation_id' => $exploitation->id,
                    'code'            => 'P' . ($index + 1) . '-' . $p,
                    'nom'             => 'DONNÉES DE DÉMONSTRATION — Parcelle ' . ($index + 1) . '.' . $p,
                    'superficie_ha'   => 1.5 + $p,
                    'localisation'    => 'Analamanga',
                    'etat'            => EtatParcelle::Active,
                ]);
            }

            // 2 campagnes par exploitation : 1 active + 1 terminée
            $variete = VarieteRiz::inRandomOrder()->first();

            // Campagne active sur la parcelle 1
            $campagneActive = Campagne::create([
                'exploitation_id' => $exploitation->id,
                'parcelle_id'     => $parcelles[0]->id,
                'variete_id'      => $variete->id,
                'nom'             => 'DONNÉES DE DÉMONSTRATION — Campagne active ' . ($index + 1),
                'date_debut'      => now()->subDays(30)->toDateString(),
                'date_fin_prevue' => now()->addDays(90)->toDateString(),
                'statut'          => StatutCampagne::Active,
                'budget_eau_m3'   => 500.00,
            ]);

            // Campagne terminée sur la parcelle 2
            $campagneTerminee = Campagne::create([
                'exploitation_id' => $exploitation->id,
                'parcelle_id'     => $parcelles[1]->id,
                'variete_id'      => $variete->id,
                'nom'             => 'DONNÉES DE DÉMONSTRATION — Campagne terminée ' . ($index + 1),
                'date_debut'      => now()->subDays(150)->toDateString(),
                'date_fin_prevue' => now()->subDays(30)->toDateString(),
                'date_fin_reelle' => now()->subDays(25)->toDateString(),
                'statut'          => StatutCampagne::Terminee,
                'budget_eau_m3'   => 400.00,
            ]);

            // Irrigations sur la campagne active (budget 500 m³)
            Irrigation::create([
                'exploitation_id' => $exploitation->id,
                'campagne_id'     => $campagneActive->id,
                'user_id'         => $techniciens[0]->id,
                'volume_m3'       => 120.00,
                'date_irrigation' => now()->subDays(20)->toDateString(),
                'observation'     => 'DONNÉES DE DÉMONSTRATION',
            ]);
            Irrigation::create([
                'exploitation_id' => $exploitation->id,
                'campagne_id'     => $campagneActive->id,
                'user_id'         => $techniciens[1]->id,
                'volume_m3'       => 80.00,
                'date_irrigation' => now()->subDays(10)->toDateString(),
                'observation'     => 'DONNÉES DE DÉMONSTRATION',
            ]);

            // 2 incidents sur la campagne active : 1 en attente + 1 validé
            Incident::create([
                'exploitation_id' => $exploitation->id,
                'campagne_id'     => $campagneActive->id,
                'declare_par'     => $techniciens[0]->id,
                'type'            => TypeIncident::Cyclone,
                'gravite'         => 3,
                'description'     => 'DONNÉES DE DÉMONSTRATION — Incident en attente',
                'date_incident'   => now()->subDays(5)->toDateString(),
                'statut'          => StatutIncident::EnAttente,
            ]);

            Incident::create([
                'exploitation_id' => $exploitation->id,
                'campagne_id'     => $campagneActive->id,
                'declare_par'     => $techniciens[1]->id,
                'valide_par'      => $responsable->id,
                'type'            => TypeIncident::Pyriculariose,
                'gravite'         => 2,
                'description'     => 'DONNÉES DE DÉMONSTRATION — Incident validé',
                'date_incident'   => now()->subDays(15)->toDateString(),
                'statut'          => StatutIncident::Valide,
                'date_decision'   => now()->subDays(14),
            ]);
        }
    }
}