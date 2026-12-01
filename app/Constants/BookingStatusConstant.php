<?php

namespace App\Constants;

enum BookingStatusConstant: string
{
    case HOLD = 'hold';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';
    case REFUNDED = 'refunded';
}
