<?php

namespace App\Services;

use App\Models\InAppNotification;

class NotificationService
{
    public function notify(int $regId, string $title, ?string $message = null, string $type = 'info', ?string $link = null): void
    {
        InAppNotification::create([
            'Reg_id' => $regId,
            'Title' => $title,
            'Message' => $message,
            'Type' => $type,
            'Link' => $link,
            'Is_read' => 0,
            'Created_at' => now(),
        ]);
    }
}
