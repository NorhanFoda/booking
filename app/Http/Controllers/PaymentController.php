<?php

namespace App\Http\Controllers;

use App\Constants\PaymentStatusConstant;
use App\Exceptions\CancelledBookingException;
use App\Exceptions\ConfirmedBookingException;
use App\Exceptions\ExpiredBookingException;
use App\Exceptions\PaymentCreationFailedException;
use App\Http\Requests\Booking\PaymentRequest;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\PaymentService;
use Exception;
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
        $data = $request->validated();
        $url = '';
        try {
            DB::transaction(function () use ($data, &$url) {
                $payment = $this->paymentService->createPayment($data['booking_id']);
                $url = $payment->payment_url;
            });
            return $this->success(message: 'Click this URL to pay now', data: ['url' => $url]);
        } catch (
            PaymentCreationFailedException |
            ExpiredBookingException |
            ConfirmedBookingException |
            CancelledBookingException $e
        ) {
            return $this->error(message: $e->getMessage());
        }
    }

    public function confirmPayment()
    {
        $data = request()->all();
        try {
            $booking = DB::transaction(function () use ($data) {
                $payment = $this->paymentService->updatePayment($data);
                $booking = $this->bookingService->updateBooking($payment);
                return $booking;
            });
            return $this->success(message: 'Booking Confirmed successfully', data: ['booking' => $booking]);
        } catch (Exception $e)
        {
            return $this->error(message: $e->getMessage());
        }
        
    }
}
