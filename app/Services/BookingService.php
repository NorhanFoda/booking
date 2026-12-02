<?php

namespace App\Services;

use App\Constants\BookingStatusConstant;
use App\Constants\PaymentStatusConstant;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Traits\BookingTrait;
use Illuminate\Support\Facades\Auth;

class BookingService
{
    use BookingTrait;

    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function createBooking(Event $event, array $data = []): Booking
    {
        $existingBooking = Auth::user()->bookings()
            ->where('event_id', $event->id)
            ->onlyHold()
            ->first();
        if ($existingBooking) {
            return $existingBooking;
        }

        return Auth::user()->bookings()->create($this->prepareBooking($event, $data));
    }

    public function prepareBooking(Event $event, array $data = []): array
    {
        return array_merge($data, [
            'event_id' => $event->id,
            'seat_price' => $event->price,
            'total_amount' => (int) $data['seats_count'] * $event->price,
            'expires_at' => now()->addMinutes(10),
        ]);
    }

    public function updateBooking(Payment $payment): Booking
    {
        $payment->load('booking.event');
        $booking = $payment->booking;
        if ($payment->status === PaymentStatusConstant::CONFIRMED) {
            if ($booking->is_hold) {
                $booking = $this->confirmBooking($booking);
            } elseif ($booking->is_expired) {
                $booking = $this->createNewBookingOrRefund($booking, $payment);
            }

            // TODO:: check for booking status at the end to return the proper message to user
        }

        return $booking->refresh();
        // TODO:: update booking and the rest of the logic
        /**
         * 1- success:
         * - booking holding -> continue happy scenario
         * - booking expired and seats released -> refund + notification to admin
         * 2- failed:
         * - booking holding -> pay again
         * - booking expired -> new booking
         * 3- unknown:
         * booking hold -> send webhook to check payment status + notification to admin + admin may have the choice to increase the hold time
         */
    }

    private function confirmBooking(Booking $booking): Booking
    {
        $booking->update(['status' => BookingStatusConstant::CONFIRMED]);

        return $booking->refresh();
    }

    private function createNewBookingOrRefund(Booking $booking, Payment $payment): Booking
    {
        $event = $booking->event;
        if ($event->haveEnoughSeats($booking->seats_count)) {
            $newBooking = $booking->replicate();
            $newBooking->expires_at = now()->addMinutes(10);
            $newBooking->status = BookingStatusConstant::CONFIRMED;
            $newBooking->save();
            $event->decrement('remaining_seats', $booking->seats_count);

            return $newBooking;
        }

        $this->paymentService->refund($payment);
        $booking->update(['status' => BookingStatusConstant::REFUNDED]);

        return $booking->refresh();
    }
}
