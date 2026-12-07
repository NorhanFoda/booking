<?php

namespace App\Console\Commands;

use App\Constants\BookingStatusConstant;
use App\Models\Booking;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:mark-expired-bookings-command')]
#[Description('get all expired bookings and change its status to "expired"')]
class MarkExpiredBookingsCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredBooking = Booking::with('event')->where('status', BookingStatusConstant::HOLD)
            ->where('expires_at', '<', now())->get();
        foreach ($expiredBooking as $booking) {
            DB::transaction(function () use ($booking) {
                $booking = Booking::lockForUpdate()->find($booking->id);
                if ($booking->status === BookingStatusConstant::HOLD) {
                    $booking->update([
                        'status' => BookingStatusConstant::EXPIRED,
                    ]);
                    $booking->event->increment('remaining_seats', $booking->seats_count);
                }
            });
        }
    }
}