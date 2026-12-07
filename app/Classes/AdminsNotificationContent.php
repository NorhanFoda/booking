<?php

namespace App\Classes;

class AdminsNotificationContent
{
    public function __construct(
        public string $subject,
        public string $message,
        public array $attachments = []
    ) {}
}
