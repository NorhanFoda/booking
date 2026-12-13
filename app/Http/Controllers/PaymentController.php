<?php

namespace App\Http\Controllers;

use App\Exceptions\CancelledBookingException;
use App\Exceptions\ConfirmedBookingException;
use App\Exceptions\ExpiredBookingException;
use App\Exceptions\PaymentCreationFailedException;
use App\Http\Requests\Booking\PaymentRequest;
use App\Services\BookingService;
use App\Services\PaymentService;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PaymentController extends BaseApiController
{
    public function __construct(
        protected PaymentService $paymentService,
        protected BookingService $bookingService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function pay(PaymentRequest $request)
    {
        try {
            $data = $request->validated();
            $url = DB::transaction(function () use ($data) {
                $payment = $this->paymentService->createPayment($data['booking_id']);
                return $payment->payment_url;
            });

            return $this->success(message: 'Click this URL to pay now', data: ['url' => $url]);
        } catch (
            PaymentCreationFailedException |
            ExpiredBookingException |
            ConfirmedBookingException |
            CancelledBookingException $e
        ) {
            return $this->error(message: $e->getMessage(), code: Response::HTTP_CONFLICT);
        }
    }

    public function confirmPayment()
    {
        try {
            $data = request()->all();
            $booking = DB::transaction(function () use ($data) {
                $payment = $this->paymentService->updatePayment($data);
                $booking = $this->bookingService->updateBooking($payment);
                return $booking;
            });

            return $this->success(message: $booking->status->getMessage(), data: ['booking' => $booking]);
        } catch (Exception $e) {
            return $this->error(message: $e->getMessage());
        }
    }
}