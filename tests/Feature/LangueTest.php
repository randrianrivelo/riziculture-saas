<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LangueTest extends TestCase
{
    use RefreshDatabase;

    public function test_messages_erreur_connexion_viennent_de_lang_mg(): void
    {
        User::factory()->create([
            'email'    => 'test@example.mg',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/connexion', [
            'email'    => 'test@example.mg',
            'password' => 'mauvais',
        ]);

        $response->assertSessionHasErrors('email');

        $message = session('errors')->first('email');

        // Message attendu de lang/mg/auth.php
        $this->assertSame(
            'Ity email sy tenimiafina ity dia tsy mifanaraka.',
            $message
        );
    }
}