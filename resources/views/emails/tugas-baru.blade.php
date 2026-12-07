<div style="font-family: Arial, sans-serif; color: #1e293b;">
    <h2 style="color:#1e3a6e;">Anda mendapat tugas baru</h2>

    <p>Halo {{ $laporan->teknisi->nama_user }}, admin menugaskan perbaikan berikut kepada Anda:</p>

    @include('emails.partials.detail')

    <p>Tekan <strong>Mulai Perbaikan</strong> saat mulai bekerja, lalu unggah foto bukti setelah selesai.</p>

    <p><a href="{{ route('teknisi.detail-laporan', $laporan->id_laporan) }}">Buka tugas di {{ config('app.name') }}</a></p>
</div>
