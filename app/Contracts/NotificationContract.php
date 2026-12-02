<?php

namespace App\Contracts;

use Illuminate\Support\Facades\Notification;

interface NotificationContract
{
    public function send(array $users, array|Notification $contents);
}