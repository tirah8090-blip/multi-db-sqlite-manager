<?php

namespace Database\Factories;

use App\Models\ProgramStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramStudyFactory extends Factory
{
    protected $model = ProgramStudy::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->bothify('??####'),
            'name' => $this->faker->words(3, true),
        ];
    }
}
