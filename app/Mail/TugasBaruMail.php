<?php

namespace App\Mail;

use App\Models\Laporan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// Dikirim ke teknisi saat admin menugaskannya
class TugasBaruMail extends Mailable implements ShouldQueue
{
    // ShouldQueue: email masuk antrean (tabel jobs) lalu dikirim oleh `php artisan queue:work`,
    // jadi tombol tidak menunggu Gmail. SerializesModels: yang disimpan di antrean hanya id laporan.
    use Queueable, SerializesModels;

    public function __construct(public Laporan $laporan)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tugas baru ' . $this->laporan->nomor_tiket,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tugas-baru',
        );
    }
}
