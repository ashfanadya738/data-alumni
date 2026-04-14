<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PermohonanDitolak extends Notification
{
    use Queueable;

    protected $permohonan;
    protected $alasan;

    public function __construct($permohonan, $alasan = null)
    {
        $this->permohonan = $permohonan;
        $this->alasan     = $alasan ?? 'Tidak ada alasan yang diberikan.';
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Permohonan Sekolah Ditolak')
            ->greeting('Halo, ' . $notifiable->nama_pengguna . '!')
            ->line('Mohon maaf, permohonan sekolah Anda telah **ditolak**.')
            ->line('**Nama Sekolah:** ' . $this->permohonan->nama_sekolah)
            ->line('**Alasan:** ' . $this->alasan)
            ->action('Lihat Detail', url('/permohonan-sekolah/' . $this->permohonan->id))
            ->line('Silakan hubungi kami jika ada pertanyaan lebih lanjut.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'         => 'Permohonan Ditolak',
            'pesan'         => 'Permohonan sekolah ' . $this->permohonan->nama_sekolah . ' telah ditolak. Alasan: ' . $this->alasan,
            'permohonan_id' => $this->permohonan->id,
            'status'        => 'ditolak',
        ];
    }
}