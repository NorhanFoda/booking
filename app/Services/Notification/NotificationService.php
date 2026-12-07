<?php

namespace App\Services\Notification;

use App\Classes\AdminsNotificationContent;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\AdminsNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as FacadesNotification;


class NotificationService
{
    public function notifyAdminAboutBookingRefund(Booking $booking)
    {
        // $admins = User::onlyAdmins()->get();
        $adminsIds = User::where('id', 1)->pluck('id')->toArray();
        $booking->load('event', 'user');
        $content = new AdminsNotificationContent(
            subject: 'Booking Refund Notification',
            message: 'This is a notification about booking refund for event: ' . $booking->event?->title . ' for user: ' . $booking->user?->name . ' at: ' . $booking->updated_at?->format('Y-m-d H:i')
        );
        $this->sendNotificationToMany($adminsIds, new AdminsNotification($content));
    }
    public function sendNotificationToMany(array $usersIds, Notification $notification): void
    {
        $users = User::whereIn('id', $usersIds)->get();
        FacadesNotification::send($users, $notification);
    }
}
