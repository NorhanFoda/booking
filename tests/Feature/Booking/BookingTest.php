<?php

namespace Tests\Feature\Booking;

use App\Constants\BookingStatusConstant;
use App\Constants\PaymentStatusConstant;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\AdminsNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Notification;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function createHoldBookingWithPendingPayment(): array
    {
        $booking = Booking::factory()->create();

        $response1 = $this->actingAs($booking->user, 'sanctum')->postJson('api/pay', ['booking_id' => $booking->id]);
        $response1->assertStatus(200);
        $response1->assertJsonFragment(['message' => 'Click this URL to pay now']);

        $payment = $booking->payments()->latest()->first();
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => PaymentStatusConstant::PENDING]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::PENDING]);
        $this->assertDatabaseCount('payment_histories', 1);

        return [$booking, $payment, $booking->event];
    }

    public function test_pay_url_returns_payment_url_and_create_pending_payment(): void
    {
        $this->createHoldBookingWithPendingPayment();
    }

    public function test_payment_webhook_confirms_holding_booking(): void
    {
        [$booking, $payment] = $this->createHoldBookingWithPendingPayment();

        $response2 = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response2->assertStatus(200);

        $booking->refresh();
        $payment->refresh();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => BookingStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseCount('payment_histories', 2);
    }

    public function test_double_payment_webhook_on_holding_booking_confirms_only_once(): void
    {
        [$booking, $payment, $event] = $this->createHoldBookingWithPendingPayment();
        $remaining_seats = $event->remaining_seats;

        $this->app['auth']->forgetGuards();
        $response2 = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);
        $response3 = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response2->assertStatus(200);
        $response3->assertStatus(200);

        $booking->refresh();
        $payment->refresh();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => BookingStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseCount('payment_histories', 2);
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'remaining_seats' => $remaining_seats]);
    }

    public function test_payment_webhook_on_expired_booking_with_available_seats_confirm_booking(): void
    {
        [$booking, $payment, $event] = $this->createHoldBookingWithPendingPayment();
        $booking->update(['status' => BookingStatusConstant::EXPIRED]);
        $event->update(['remaining_seats' => $event->remaining_seats + $booking->seats_count]);
        $booking->refresh();
        $event->refresh();
        $remaining_seats = $event->remaining_seats;

        $response = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response2 = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response->assertStatus(200);
        $response2->assertStatus(200);
        $payment->refresh();
        $event->refresh();
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::CONFIRMED]);
        $this->assertDatabaseCount('payment_histories', 2);

        // assert it created new booking
        $this->assertNotEquals($booking->id, $payment->booking_id);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => BookingStatusConstant::EXPIRED]);
        $this->assertDatabaseCount('bookings', 2);
        $newBooking = $payment->booking;
        $this->assertDatabaseHas('bookings', ['id' => $newBooking->id, 'status' => BookingStatusConstant::CONFIRMED]);
        // assert it decreased events remaining seats again
        $this->assertDatabaseHas('events', ['id' => $event->id, 'remaining_seats' => $remaining_seats - $newBooking->seats_count]);
    }

    public function test_payment_webhook_on_expired_booking_without_available_seats_refunds_booking_and_payment_and_notify_admins(): void
    {
        [$booking, $payment, $event] = $this->createHoldBookingWithPendingPayment();
        $booking->update(['status' => BookingStatusConstant::EXPIRED]);
        $event->update(['remaining_seats' => 0]);
        $booking->refresh();
        $event->refresh();

        $admin = User::factory()->create(['id' => 1]);
        Notification::fake();

        $response = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response->assertStatus(200);
        $payment->refresh();
        $event->refresh();

        // assert it refunds booking and payment
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => BookingStatusConstant::REFUNDED]);
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => PaymentStatusConstant::REFUNDED]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::REFUNDED]);
        $this->assertDatabaseCount('payment_histories', 3);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'remaining_seats' => 0]);

        Notification::assertSentTo($admin, AdminsNotification::class, function ($notification, $channels) {
            return in_array('mail', $channels) && in_array('database', $channels);
        });
        Notification::assertSentToTimes($admin, AdminsNotification::class, 1);
    }

    public function test_payment_webhook_on_cancelled_booking_refunds_booking_and_notify_admins(): void
    {
        [$booking, $payment, $event] = $this->createHoldBookingWithPendingPayment();
        $booking->update(['status' => BookingStatusConstant::CANCELLED]);
        $event->update(['remaining_seats' => $event->remaining_seats + $booking->seats_count]);
        $booking->refresh();
        $event->refresh();
        $remaining_seats = $event->remaining_seats;

        $admin = User::factory()->create(['id' => 1]);
        Notification::fake();

        $response = $this->postJson('api/confirm-payment', [
            'transaction_id' => $payment->transaction_id,
            'status' => 'success',
            'amount' => $payment->total_amount,
            'currency' => 'EGP',
            'paid_at' => now()
        ]);

        $response->assertStatus(200);
        $payment->refresh();
        $event->refresh();

        // assert it refunds payment
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => BookingStatusConstant::CANCELLED]);
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => PaymentStatusConstant::REFUNDED]);
        $this->assertDatabaseHas('payment_histories', ['payment_id' => $payment->id, 'status' => PaymentStatusConstant::REFUNDED]);
        $this->assertDatabaseCount('payment_histories', 3);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'remaining_seats' => $remaining_seats]);

        Notification::assertSentTo($admin, AdminsNotification::class, function ($notification, $channels) {
            return in_array('mail', $channels) && in_array('database', $channels);
        });
        Notification::assertSentToTimes($admin, AdminsNotification::class, 1);
    }

    public function test_payment_fails_on_hold_booking_with_past_expires_at(): void
    {
        $booking = Booking::factory()->create();
        $booking->update(['expires_at' => $booking->expires_at->subMinutes(10)]);
        $booking->refresh();

        $response1 = $this->actingAs($booking->user, 'sanctum')->postJson('api/pay', ['booking_id' => $booking->id]);
        $response1->assertStatus(Response::HTTP_CONFLICT);
        $response1->assertJsonFragment(['message' => 'This booking is either expired or not found']);

        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payment_histories', 0);
    }

    public function test_mark_expired_bookings_command_exists()
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('app:mark-expired-bookings-command');
    }
    
    public function test_command_expires_only_hold_bookings_past_expiry()
    {
        $expired = Booking::factory()->holdPastExpiry()->create();
        $valid = Booking::factory()->create();
        $confirmed = Booking::factory()->confirmed()->holdPastExpiry()->create();

        $expiredOriginalSeats = $expired->seats_count + $expired->event->remaining_seats;
        $validSeats = $valid->event->remaining_seats;
        $confirmedSeats = $confirmed->event->remaining_seats;

        $this->assertDatabaseHas('bookings', ['id' => $expired->id, 'status' => BookingStatusConstant::HOLD]);
        $this->assertDatabaseHas('bookings', ['id' => $valid->id, 'status' => BookingStatusConstant::HOLD]);
        $this->assertDatabaseHas('bookings', ['id' => $confirmed->id, 'status' => BookingStatusConstant::CONFIRMED]);

        $this->artisan('app:mark-expired-bookings-command')->assertSuccessful();

        $expired->refresh();
        $valid->refresh();
        $confirmed->refresh();

        $this->assertDatabaseHas('bookings', ['id' => $expired->id, 'status' => BookingStatusConstant::EXPIRED]);
        $this->assertDatabaseHas('events', ['id' => $expired->event_id, 'remaining_seats' => $expiredOriginalSeats]);

        $this->assertDatabaseHas('bookings', ['id' => $valid->id, 'status' => BookingStatusConstant::HOLD]);
        $this->assertDatabaseHas('events', ['id' => $valid->event_id, 'remaining_seats' => $validSeats]);

        $this->assertDatabaseHas('bookings', ['id' => $confirmed->id, 'status' => BookingStatusConstant::CONFIRMED]);
        $this->assertDatabaseHas('events', ['id' => $confirmed->event_id, 'remaining_seats' => $confirmedSeats]);
    }
}