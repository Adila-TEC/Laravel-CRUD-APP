<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>$this->faker->name(),
            'email'=>$this->faker->unique()->safeEmail,
            'age'=>$this->faker->numberBetween(22,45),
            'date_of_birth'=>$this->faker->date('Y-m-d'),
            'gender'=>$this->faker->randomElement(['male','female']), //for enum gender
            'score'=>$this->faker->numberBetween(0,100), //or you can use randomDigit, this will return btn 0 to 9
        ];

    }
}
