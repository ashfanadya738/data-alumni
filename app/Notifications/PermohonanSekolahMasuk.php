<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PermohonanSekolahMasuk extends Notification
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
            ->subject('🔔 Permohonan Sekolah Baru Masuk')
            ->greeting('Halo, ' . $notifiable->nama_pengguna . '!')
            ->line('Ada permohonan sekolah baru yang membutuhkan persetujuan Anda.')
            ->line('**Nama Sekolah:** ' . $this->permohonan->nama_sekolah)
            ->line('**Kode:** ' . $this->permohonan->kode_permohonan)
            ->line('**Email Kontak:** ' . $this->permohonan->email_kontak)
            ->action('Lihat Permohonan', url('/permohonan-sekolah/' . $this->permohonan->id))
            ->salutation('Sistem Alumni');
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'         => 'Permohonan Sekolah Baru',
            'pesan'         => 'Sekolah ' . $this->permohonan->nama_sekolah . ' mengajukan permohonan',
            'permohonan_id' => $this->permohonan->id,
            'status'        => $this->permohonan->status_permohonan,
        ];
    }
}