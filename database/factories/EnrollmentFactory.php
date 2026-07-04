<?php

namespace Database\Factories;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'grade' => $this->faker->optional()->randomElement(['A', 'B', 'C', 'D', 'E']),
            'status' => 'enrolled',
        ];
    }
}
