<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'nom'      => fake()->name(),
            'email'    => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password123'),
            'role'     => Role::Technicien,
            'actif'    => true,
        ];
    }

    public function administrateur(): static
    {
        return $this->state(fn () => [
            'role'            => Role::Administrateur,
            'exploitation_id' => null,
        ]);
    }

    public function responsable(): static
    {
        return $this->state(fn () => ['role' => Role::Responsable]);
    }

    public function technicien(): static
    {
        return $this->state(fn () => ['role' => Role::Technicien]);
    }
}