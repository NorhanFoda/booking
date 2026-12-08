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
        $seats = fake()->numberBetween(1, 5);

        return [
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
            'seats_count' => $seats,
            'seat_price' => fn(array $a) => Event::find($a['event_id'])->price,
            'total_amount' => fn(array $a) => $a['seats_count'] * Event::find($a['event_id'])->price,
            'status' => BookingStatusConstant::HOLD,
            'expires_at' => now()->addMinutes(10),
        ];
    }

    public function configure(): static
{
    return $this->afterCreating(function (Booking $booking) {
        $booking->event->decrement('remaining_seats', $booking->seats_count);
    });
}

    public function confirmed(): static
    {
        return $this->state(['status' => BookingStatusConstant::CONFIRMED]);
    }

    public function expired(): static
    {
        return $this->state(['expires_at' => now()->subMinute(), 'status' => BookingStatusConstant::EXPIRED]);
    }

    public function holdPastExpiry(): static
    {
        return $this->state(['expires_at' => now()->subMinute()]);
    }
}