<?php

namespace App\Constants;

enum BookingStatusConstant: string
{
    case HOLD = 'hold';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';
    case REFUNDED = 'refunded';

    public function getMessage(): string
    {
        return match ($this) {
            self::HOLD => 'Booking is in hold for 10 minutes',
            self::CONFIRMED => 'Booking is confirmed successfully',
            self::CANCELLED => 'Booking is cancelled',
            self::EXPIRED => 'Booking is expired',
            self::REFUNDED => 'Booking is refunded'
        };
    }
}