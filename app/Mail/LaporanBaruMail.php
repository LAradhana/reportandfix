<?php

namespace App\Mail;

use App\Models\Laporan;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Dikirim ke admin saat pelapor membuat laporan baru
class LaporanBaruMail extends Mailable
{
    public function __construct(public Laporan $laporan)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laporan baru ' . $this->laporan->nomor_tiket,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.laporan-baru',
        );
    }
}
