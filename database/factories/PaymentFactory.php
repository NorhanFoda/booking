<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $booking = Booking::inRandomOrder()->first();

        return [
            'booking_id' => $booking->id,
            'transaction_id' => Str::rand(12),
            'seats_count' => $booking->seats_count,
            'seat_price' => $booking->seat_price,
            'total_amount' => $booking->seats_count * $booking->seat_price,
            'date' => fake()->date(format: 'Y-m-d', max: 'now'),
        ];
    }
}
