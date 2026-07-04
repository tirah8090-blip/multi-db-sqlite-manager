<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'course_id' => 'CRS' . $this->faker->unique()->numerify('######'),
            'name' => $this->faker->words(3, true),
            'credits' => $this->faker->numberBetween(1, 6),
        ];
    }
}
