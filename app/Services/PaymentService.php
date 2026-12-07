<?php

namespace App\Services;

use App\Constants\PaymentStatusConstant;
use App\Exceptions\PaymentNotFoundException;
use App\Models\Booking;
use App\Models\Payment;
use App\Traits\BookingTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentService
{
    use BookingTrait;

    public function createPayment(int|string $bookingId, ?array $data = []): Payment
    {
        $booking = Auth::user()->bookings()->findOrFail($bookingId);
        $booking->load('payments');
        $this->checkBookingStatusForPayment($booking);
        $existingPayment = $booking->payments()->where('status', PaymentStatusConstant::PENDING)->first();
        if ($existingPayment) {
            return $existingPayment;
        }
        $data = $this->preparePayment($booking, $data);
        $payment = Payment::create($data);
        $payment->history()->create($this->preparePaymentHistory($payment));

        return $payment;
    }

    private function preparePayment(Booking $booking, ?array $data = []): array
    {
        return array_merge($data, [
            'booking_id' => $booking->id,
            'transaction_id' => Str::random(12),
            'seats_count' => $booking->seats_count,
            'seat_price' => $booking->seat_price,
            'total_amount' => $booking->total_amount,
            'payment_url' => config('payment.test_payment.url') . '&booking=' . $booking->id . '&amount=' . $booking->total_amount,
            'date' => now(),
        ]);
    }

    private function preparePaymentHistory(Payment $payment): array
    {
        return [
            'payment_id' => $payment->id,
            'status' => PaymentStatusConstant::PENDING,
            'date' => now(),
        ];
    }

    public function getPaymentStatus(string $status): PaymentStatusConstant
    {
        return match ($status) {
            'success' => PaymentStatusConstant::CONFIRMED,
            'failed', 'error' => PaymentStatusConstant::FAILED,
            'cancelled' => PaymentStatusConstant::CANCELLED,
        };
    }

    public function updatePayment(array $data): Payment
    {
        $payment = Payment::lockForUpdate()->where('transaction_id', $data['transaction_id'])?->first();
        if (! $payment) {
            throw new PaymentNotFoundException;
        }
        $paymentStatus = $this->getPaymentStatus($data['status']);
        if ($payment->status === $paymentStatus || $payment->status === PaymentStatusConstant::REFUNDED) {
            return $payment->refresh();
        }
        $payment->history()->create([
            'status' => $paymentStatus,
            'date' => now(),
            'payload' => $data,
        ]);
        $payment->update(['status' => $paymentStatus]);

        return $payment->refresh();
    }

    public function refund(Payment $payment): Payment
    {
        $payment->update(['status' => PaymentStatusConstant::REFUNDED]);
        $historyData = $this->preparePaymentHistory($payment);
        $historyData['status'] = PaymentStatusConstant::REFUNDED;
        $payment->history()->create($historyData);

        return $payment->refresh();
    }
}
