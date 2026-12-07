<div style="font-family: Arial, sans-serif; color: #1e293b;">
    <h2 style="color:#047857;">Laporan Anda sudah selesai</h2>

    <p>Halo {{ $laporan->user->nama_user }}, kerusakan yang Anda laporkan sudah diperbaiki.</p>

    @include('emails.partials.detail')

    @if ($catatan)
        <p><strong>Catatan teknisi:</strong> {{ $catatan }}</p>
    @endif

    <p>Jika fasilitas masih rusak, silakan buat laporan baru.</p>

    <p><a href="{{ route('pelapor.laporan-saya') . '#laporan-' . $laporan->id_laporan }}">Lihat laporan dan foto bukti di {{ config('app.name') }}</a></p>
</div>
