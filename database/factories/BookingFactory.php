<?php

namespace Database\Factories;

use App\Constants\BookingStatusConstant;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $event = Event::factory()->create();
        $seats = fake()->numberBetween(1, 5);

        return [
            'user_id' => User::factory(),
            'event_id' => $event->id,
            'seats_count' => $seats,
            'seat_price' => $event->price,
            'total_amount' => $seats * $event->price,
            'status' => BookingStatusConstant::HOLD,
            'expires_at' => now()->addMinutes(10),
        ];
    }

    public function confirmed(): static
    {
        return $this->state(['status' => BookingStatusConstant::CONFIRMED]);
    }

    public function expired(): static
    {
        return $this->state(['expires_at' => now()->subMinute()]);
    }
}
