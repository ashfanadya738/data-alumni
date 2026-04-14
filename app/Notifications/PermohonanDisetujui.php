<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PermohonanDisetujui extends Notification
{
    use Queueable;

    protected $permohonan;

    public function __construct($permohonan)
    {
        $this->permohonan = $permohonan;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Permohonan Sekolah Disetujui')
            ->greeting('Halo, ' . $notifiable->nama_pengguna . '!')
            ->line('Selamat! Permohonan sekolah Anda telah **disetujui**.')
            ->line('**Nama Sekolah:** ' . $this->permohonan->nama_sekolah)
            ->action('Lihat Detail', url('/permohonan-sekolah/' . $this->permohonan->id))
            ->line('Terima kasih telah menggunakan Sistem Alumni.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'         => 'Permohonan Disetujui',
            'pesan'         => 'Permohonan sekolah ' . $this->permohonan->nama_sekolah . ' telah disetujui',
            'permohonan_id' => $this->permohonan->id,
            'status'        => 'disetujui',
        ];
    }
}