<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

// Notifikasi lonceng: disimpan di tabel notifications (notifikasi database bawaan Laravel).
// Cara pakai:
//   $user->notify(new NotifikasiLonceng('Laporan RF-0001 ditugaskan ke Anda.', route('teknisi.detail-laporan', $id, false)));
// Tautan ditulis tanpa alamat host (argumen ketiga false) supaya tetap jalan dibuka dari laptop maupun ponsel.
class NotifikasiLonceng extends Notification
{
    public function __construct(
        public string $pesan,
        public ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Isi kolom "data" di tabel notifications
    public function toArray(object $notifiable): array
    {
        return [
            'pesan' => $this->pesan,
            'url' => $this->url,
        ];
    }
}
