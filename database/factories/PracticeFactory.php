<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Practice>
 */
class PracticeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "class_name" => $this -> faker -> word,
            "student_name" => $this -> faker -> name(gender: 'female'),
            "student_number" => $this -> faker -> numberBetween(100 , 200),
        ];
    }
}
