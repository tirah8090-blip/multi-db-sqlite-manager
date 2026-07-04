<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        return [
            'year' => $this->faker->year,
            'semester' => $this->faker->randomElement(['Ganjil', 'Genap']),
            'is_active' => false,
        ];
    }
}
