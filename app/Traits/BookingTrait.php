<?php

namespace App\Traits;

use App\Constants\BookingStatusConstant;
use App\Exceptions\CancelledBookingException;
use App\Exceptions\ConfirmedBookingException;
use App\Exceptions\ExpiredBookingException;
use App\Exceptions\HoldingBookingException;
use App\Models\Booking;

trait BookingTrait
{
    private function checkBookingStatusForPayment(Booking $booking)
    {
        if ($booking->status === BookingStatusConstant::CONFIRMED)
        {
            throw new ConfirmedBookingException();
        }
        if ($booking->status === BookingStatusConstant::CANCELLED)
        {
            throw new CancelledBookingException();
        }
        if ($booking->status === BookingStatusConstant::EXPIRED || $booking->expires_at->isPast()) {
            throw new ExpiredBookingException();
        }
    }

    private function checkBookingStatus(Booking $booking)
    {
        if ($booking->status === BookingStatusConstant::CONFIRMED)
        {
            throw new ConfirmedBookingException();
        }
        
        if ($booking->status === BookingStatusConstant::HOLD) {
            throw new HoldingBookingException();
        }
    }
}