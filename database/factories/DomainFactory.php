<?php

namespace Database\Factories;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DomainFactory extends Factory
{
    protected $model = Domain::class;

    public function definition(): array
    {
        return [
            'slug' => $this->faker->unique()->slug(2, false, '', '_'),
            'display_name' => $this->faker->words(3, true),
            'status' => 'active',
            'created_by' => User::factory(),
        ];
    }
}
