@extends('layouts.app')

@section('title', 'Laporan Masuk')
@section('deskripsi', 'Laporan yang belum diteruskan (status Dilaporkan). Periksa satu per satu, mulai dari yang paling lama menunggu.')

@section('content')

    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Menunggu pemeriksaan</h2>
                <p class="kartu-sub">{{ $laporan->count() }} laporan belum diteruskan</p>
            </div>
        </div>

        @if ($laporan->isEmpty())
            <x-kosong judul="Tidak ada laporan masuk" pesan="Semua laporan sudah ditolak atau diteruskan ke teknisi." />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Barang</th>
                            <th>Pelapor</th>
                            <th>Pemeriksaan</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporan as $item)
                            <tr>
                                <td>
                                    <p class="font-medium text-slate-900">{{ $item->nomor_tiket }}</p>
                                    <p class="text-xs text-slate-500">Masuk {{ $item->created_at->diffForHumans() }}</p>
                                </td>

                                <td>
                                    <p class="font-medium text-slate-900">{{ $item->barang->nama_lengkap ?? 'Lainnya' }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->ruangan->kode_ruangan }} · {{ $item->kategori->nama_kategori }}</p>
                                </td>

                                <td>{{ $item->user->nama_user }}</td>

                                <td>
                                    @if ($item->hasil_pemeriksaan === 'layak')
                                        <span class="badge badge-hijau">Layak diteruskan</span>
                                    @elseif ($item->hasil_pemeriksaan === 'tidak_layak')
                                        <span class="badge badge-merah">Tidak layak</span>
                                    @else
                                        <span class="badge badge-abu">Belum diperiksa</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="tombol tombol-utama tombol-kecil">Periksa</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
