<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PermohonanSekolahBaru extends Notification
{
    use Queueable;

    protected $permohonan;

    public function __construct($permohonan)
    {
        $this->permohonan = $permohonan;
    }

    public function via($notifiable)
    {
        return ['database', 'mail']; // tambah mail
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Permohonan Sekolah Baru - ' . $this->permohonan->nama_sekolah)
            ->greeting('Halo, ' . $notifiable->nama_pengguna . '!')
            ->line('Ada permohonan sekolah baru yang masuk dan membutuhkan persetujuan Anda.')
            ->line('**Nama Sekolah:** ' . $this->permohonan->nama_sekolah)
            ->line('**Status:** ' . ucfirst($this->permohonan->status_permohonan))
            ->action('Lihat Permohonan', url('/permohonan-sekolah/' . $this->permohonan->id))
            ->line('Silakan login untuk menyetujui atau menolak permohonan ini.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'          => 'Permohonan Sekolah Baru',
            'pesan'          => 'Sekolah ' . $this->permohonan->nama_sekolah . ' mengajukan permohonan',
            'permohonan_id'  => $this->permohonan->id,
            'status'         => $this->permohonan->status_permohonan,
        ];
    }
}