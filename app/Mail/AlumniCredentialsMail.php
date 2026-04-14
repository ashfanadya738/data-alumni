<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AlumniCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $sekolah;
    public $email;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($nama, $sekolah, $email, $password)
    {
        $this->nama = $nama;
        $this->sekolah = $sekolah;
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Subject email
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kredensial Akun Alumni'
        );
    }

    /**
     * View email
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.alumni_credentials'
        );
    }

    /**
     * Attachment (tidak ada)
     */
    public function attachments(): array
    {
        return [];
    }
}