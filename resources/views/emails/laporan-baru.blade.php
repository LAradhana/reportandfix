<div style="font-family: Arial, sans-serif; color: #1e293b;">
    <h2 style="color:#1e3a6e;">Laporan baru masuk</h2>

    <p>{{ $laporan->user->nama_user }} melaporkan kerusakan fasilitas:</p>

    @include('emails.partials.detail')

    <p>Silakan verifikasi laporan ini: tolak dengan alasan, atau tetapkan prioritas dan tugaskan teknisi.</p>

    <p><a href="{{ route('admin.laporan.show', $laporan->id_laporan) }}">Buka laporan di {{ config('app.name') }}</a></p>
</div>
