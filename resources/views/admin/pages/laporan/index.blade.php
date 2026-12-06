@extends('layouts.app')

@section('title', 'Laporan')
@section('deskripsi', 'Semua laporan kerusakan dari pelapor, terbaru di atas.')

@section('content')

    <div class="kartu">

        {{-- Pencarian dan filter --}}
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="kartu-kepala grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_12rem_12rem_auto]">
            <div class="sm:col-span-2 xl:col-span-1">
                <label for="cari" class="sr-only">Cari laporan</label>
                <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nomor tiket, barang, kode ruangan, atau pelapor" class="isian">
            </div>

            <div>
                <label for="kategori" class="sr-only">Kategori</label>
                <select id="kategori" name="kategori" class="isian">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected($filterKategori == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="isian">
                    <option value="">Semua status</option>
                    @foreach ($status as $s)
                        <option value="{{ $s->id_status }}" @selected($filterStatus == $s->id_status)>{{ $s->nama_status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 sm:col-span-2 xl:col-span-1">
                <button type="submit" class="tombol tombol-utama flex-1 xl:flex-none">Terapkan</button>

                @if ($cari || $filterKategori || $filterStatus)
                    <a href="{{ route('admin.laporan.index') }}" class="tombol tombol-garis flex-1 xl:flex-none">Reset</a>
                @endif
            </div>
        </form>

        @if ($laporan->isEmpty())
            <x-kosong
                judul="{{ $cari || $filterKategori || $filterStatus ? 'Tidak ada laporan yang cocok' : 'Belum ada laporan' }}"
                pesan="{{ $cari || $filterKategori || $filterStatus ? 'Coba ubah kata kunci atau filter.' : 'Laporan dari pelapor akan muncul di sini.' }}" />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Barang</th>
                            <th>Pelapor</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporan as $item)
                            <tr>
                                <td>
                                    <p class="font-medium text-slate-900">{{ $item->nomor_tiket }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->created_at->translatedFormat('j M Y, H:i') }}</p>
                                </td>

                                <td>
                                    <p class="font-medium text-slate-900">{{ $item->barang->nama_lengkap ?? 'Lainnya' }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->ruangan->kode_ruangan }} · {{ $item->kategori->nama_kategori }}</p>
                                </td>

                                <td>{{ $item->user->nama_user }}</td>

                                <td><x-prioritas :nilai="$item->prioritas" /></td>

                                <td><x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" /></td>

                                <td>
                                    <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="font-semibold text-navy-700 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-3 text-sm text-slate-500">
                <p>Menampilkan {{ $laporan->firstItem() }}–{{ $laporan->lastItem() }} dari {{ $laporan->total() }} laporan</p>

                {{-- Pindah halaman (15 laporan per halaman) --}}
                @if ($laporan->hasPages())
                    <div class="flex gap-2">
                        @if ($laporan->onFirstPage())
                            <span class="tombol tombol-garis tombol-kecil opacity-50">Sebelumnya</span>
                        @else
                            <a href="{{ $laporan->previousPageUrl() }}" class="tombol tombol-garis tombol-kecil">Sebelumnya</a>
                        @endif

                        @if ($laporan->hasMorePages())
                            <a href="{{ $laporan->nextPageUrl() }}" class="tombol tombol-garis tombol-kecil">Berikutnya</a>
                        @else
                            <span class="tombol tombol-garis tombol-kecil opacity-50">Berikutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

@endsection
