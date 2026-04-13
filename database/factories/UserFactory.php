<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'passenger',
            'membership_level' => 'silver',
            'remember_token' => Str::random(10),
        ];
    }

    public function crewLead(): static
    {
        return $this->state([
            'role' => 'crew_lead',
            'membership_level' => null,
        ]);
    }

    public function passenger(string $level = 'silver'): static
    {
        return $this->state([
            'role' => 'passenger',
            'membership_level' => $level,
        ]);
    }

    public function silver(): static
    {
        return $this->passenger('silver');
    }

    public function gold(): static
    {
        return $this->passenger('gold');
    }

    public function platinum(): static
    {
        return $this->passenger('platinum');
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
