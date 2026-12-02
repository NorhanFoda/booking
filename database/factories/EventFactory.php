<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'remaining_seats' => fake()->numberBetween(1, 10000),
            'start_date' => $startDate = fake()->date(),
            'end_date' => fake()->dateTimeBetween($startDate, "$startDate +2 days")->format('Y-m-d'),
            'price' => fake()->randomFloat(2, 10, 500),
        ];
    }
}
