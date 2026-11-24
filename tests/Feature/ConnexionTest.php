<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ConnexionTest extends TestCase
{
    use RefreshDatabase;

    public function test_connexion_reussie_avec_bons_identifiants(): void
    {
        $user = User::factory()->create([
            'email'    => 'test@example.mg',
            'password' => Hash::make('password123'),
            'actif'    => true,
        ]);

        $response = $this->post('/connexion', [
            'email'    => 'test@example.mg',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/tableau-de-bord');
        $this->assertAuthenticatedAs($user);
    }

    public function test_mauvais_identifiants_donnent_le_meme_message_que_email_inconnu(): void
    {
        User::factory()->create([
            'email'    => 'test@example.mg',
            'password' => Hash::make('password123'),
        ]);

        // Mauvais mot de passe
        $response1 = $this->post('/connexion', [
            'email'    => 'test@example.mg',
            'password' => 'mauvais',
        ]);
        $response1->assertSessionHasErrors('email');
        $erreur1 = session('errors')->first('email');

        // Email inconnu
        $response2 = $this->post('/connexion', [
            'email'    => 'inconnu@example.mg',
            'password' => 'password123',
        ]);
        $response2->assertSessionHasErrors('email');
        $erreur2 = session('errors')->first('email');

        $this->assertSame($erreur1, $erreur2);
        $this->assertGuest();
    }

    public function test_compte_desactive_ne_peut_pas_se_connecter(): void
    {
        User::factory()->create([
            'email'    => 'desactive@example.mg',
            'password' => Hash::make('password123'),
            'actif'    => false,
        ]);

        $response = $this->post('/connexion', [
            'email'    => 'desactive@example.mg',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deconnexion_invalide_la_session(): void
    {
        $user = User::factory()->create(['actif' => true]);

        $this->actingAs($user)
            ->post('/deconnexion')
            ->assertRedirect('/connexion');

        $this->assertGuest();
    }

    public function test_limitation_des_tentatives_apres_5_echecs(): void
    {
        User::factory()->create([
            'email'    => 'test@example.mg',
            'password' => Hash::make('password123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/connexion', [
                'email'    => 'test@example.mg',
                'password' => 'mauvais',
            ]);
        }

        $response = $this->post('/connexion', [
            'email'    => 'test@example.mg',
            'password' => 'mauvais',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('fikasana', session('errors')->first('email'));
    }

    public function test_hash_stocke_en_argon2id(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->assertStringStartsWith('$argon2id$', $user->fresh()->password);
    }
}