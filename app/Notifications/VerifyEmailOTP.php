<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailOTP extends Notification
{
    use Queueable;

    protected $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🔐 Verifikasi Email - Kode OTP')
            ->greeting('Halo ' . $notifiable->nama_pengguna . '!')
            ->line('Terima kasih telah mendaftar di Aplikasi Alumni.')
            ->line('Berikut adalah kode OTP Anda untuk verifikasi email:')
            ->line('**' . $this->otp . '**')
            ->line('Kode ini berlaku selama 60 menit.')
            ->line('Jika Anda tidak merasa melakukan registrasi, abaikan email ini.')
            ->line('Email ini dikirim ke: ' . $notifiable->email)
            ->salutation('Salam, Tim Aplikasi Alumni');
    }
}