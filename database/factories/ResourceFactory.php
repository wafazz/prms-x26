<?php

namespace Database\Factories;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'minimum_membership_level' => 'silver',
        ];
    }

    public function silver(): static
    {
        return $this->state(['minimum_membership_level' => 'silver']);
    }

    public function gold(): static
    {
        return $this->state(['minimum_membership_level' => 'gold']);
    }

    public function platinum(): static
    {
        return $this->state(['minimum_membership_level' => 'platinum']);
    }
}
