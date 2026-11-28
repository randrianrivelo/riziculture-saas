<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupervisionTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrateur_voit_la_supervision(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $this->actingAs($admin)
            ->get('/admin/supervision')
            ->assertStatus(200)
            ->assertSee('Fitantanana ny sehatra');
    }

    public function test_responsable_recoit_403_sur_la_supervision(): void
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($responsable)
            ->get('/admin/supervision')
            ->assertStatus(403);
    }

    public function test_technicien_recoit_403_sur_la_supervision(): void
    {
        $exploitation = Exploitation::factory()->create();
        $technicien = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($technicien)
            ->get('/admin/supervision')
            ->assertStatus(403);
    }

    public function test_supervision_affiche_les_compteurs(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);
        $exploitation = Exploitation::factory()->create();
        User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/supervision')
            ->assertStatus(200)
            ->assertSee('Mpitantana ny sehatra');
    }
}