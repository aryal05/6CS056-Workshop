<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'duration' => fake()->numberBetween(1, 52),
            'fee' => fake()->randomFloat(2, 0, 10000),
            'currency' => 'NPR',
            'difficulty' => fake()->randomElement(['Easy', 'Medium', 'Hard']),
            'is_active' => fake()->boolean(),
        ];
    }
}
