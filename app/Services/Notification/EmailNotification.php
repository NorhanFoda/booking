<?php

namespace App\Services\Notification;

use App\Contracts\NotificationContract;
use Illuminate\Support\Facades\Notification;

class EmailNotification implements NotificationContract
{
    public function send(array $users, array|Notification $content)
    {
        Notification::send($users, $content);
    }
}