{{-- Rincian laporan yang sama untuk ketiga email --}}
<table cellpadding="6" style="border-collapse: collapse; font-size: 14px;">
    <tr><td style="color:#64748b;">Nomor tiket</td><td><strong>{{ $laporan->nomor_tiket }}</strong></td></tr>
    <tr><td style="color:#64748b;">Ruangan</td><td>{{ $laporan->ruangan->kode_ruangan }} - {{ $laporan->ruangan->nama_ruangan }}</td></tr>
    <tr><td style="color:#64748b;">Barang</td><td>{{ $laporan->barang->nama_lengkap ?? 'Lainnya (tidak terdaftar)' }}</td></tr>
    <tr><td style="color:#64748b;">Kategori</td><td>{{ $laporan->kategori->nama_kategori }}</td></tr>
    <tr><td style="color:#64748b;">Deskripsi</td><td>{{ $laporan->deskripsi }}</td></tr>
    @if ($laporan->prioritas)
        <tr><td style="color:#64748b;">Prioritas</td><td>{{ ucfirst($laporan->prioritas) }}</td></tr>
    @endif
</table>
