<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\BookingRefundNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function sendNotificationToMany(array $users, array $content): void
    {
        Notification::send($users, new BookingRefundNotification($content));
    }

    public function sendNotificationToOne(User $user, array $content): void
    {
        // $user->notify(new BookingRefundNotification($content));
    }
}
