<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PermohonanSekolahStatusNotification extends Notification
{
    use Queueable;

    protected $permohonan;
    protected $status;
    protected $password;

    /**
     * @param  mixed   $permohonan  Model PermohonanSekolah
     * @param  string  $status      'disetujui' | 'ditolak'
     * @param  string|null  $password  Password akun (hanya saat disetujui)
     */
    public function __construct($permohonan, string $status, ?string $password = null)
    {
        $this->permohonan = $permohonan;
        $this->status     = $status;
        $this->password   = $password;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        if ($this->status === 'disetujui') {
            return (new MailMessage)
                ->subject('✅ Permohonan Sekolah Anda Disetujui')
                ->greeting('Selamat, ' . $this->permohonan->nama_sekolah . '!')
                ->line('Permohonan pendaftaran sekolah Anda telah **disetujui**.')
                ->line('Berikut adalah informasi akun Anda untuk login ke sistem:')
                ->line('**Email:** ' . $this->permohonan->email_kontak)
                ->line('**Password:** ' . $this->password)
                ->action('Login Sekarang', url('/login'))
                ->line('Segera login dan ganti password Anda setelah masuk.')
                ->salutation('Terima kasih, Tim Sistem Alumni');
        }

        return (new MailMessage)
            ->subject('❌ Permohonan Sekolah Anda Ditolak')
            ->greeting('Halo, ' . $this->permohonan->nama_sekolah)
            ->line('Mohon maaf, permohonan pendaftaran sekolah Anda **tidak dapat disetujui** saat ini.')
            ->line('Kode permohonan: **' . $this->permohonan->kode_permohonan . '**')
            ->line('Silakan hubungi administrator untuk informasi lebih lanjut.')
            ->action('Ajukan Ulang', url('/register-sekolah'))
            ->salutation('Terima kasih, Tim Sistem Alumni');
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'          => 'Status Permohonan: ' . ucfirst($this->status),
            'pesan'          => 'Permohonan ' . $this->permohonan->nama_sekolah . ' telah ' . $this->status,
            'permohonan_id'  => $this->permohonan->id,
            'status'         => $this->status,
        ];
    }
}