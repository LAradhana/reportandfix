<?php

namespace App\Mail;

use App\Models\Laporan;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Dikirim ke pelapor saat teknisi mengunggah foto bukti (laporan Selesai)
class LaporanSelesaiMail extends Mailable
{
    public function __construct(public Laporan $laporan, public ?string $catatan = null)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laporan ' . $this->laporan->nomor_tiket . ' selesai',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.laporan-selesai',
        );
    }
}
