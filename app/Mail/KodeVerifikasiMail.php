<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Email berisi kode verifikasi 6 digit saat pendaftaran akun admin. */
class KodeVerifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $kode,
        public string $nama,
        public int $berlakuMenit = 10,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Pendaftaran — ARAHIN Dasbor Admin',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kode-verifikasi',
        );
    }
}