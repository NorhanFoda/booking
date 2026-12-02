<?php

namespace Database\Factories;

use App\Constants\BookingStatusConstant;
use App\Models\Payment;
use App\Models\PaymentHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentHistory>
 */
class PaymentHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $payment = Payment::inRandomOrder()->first();

        return [
            'payment_id' => $payment->id,
            'status' => fake()->randomElement(BookingStatusConstant::cases()),
            'date' => fake()->date(format: 'Y-m-d', max: 'now'),
            'payload' => [
                'transaction_id' => fake()->uuid(),
                'gateway' => fake()->randomElement(['stripe', 'paymob', 'paypal']),
                'status' => fake()->randomElement(['success', 'failed', 'pending']),
                'amount' => $payment->total_amount,
                'currency' => 'EGP',
                'created_at' => now()->toISOString(),
            ],
        ];
    }
}
