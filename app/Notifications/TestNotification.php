<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TestNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul' => 'Test Notifikasi',
            'pesan' => 'Ini adalah notifikasi test',
            'waktu' => now()->toDateTimeString()
        ];
    }
}