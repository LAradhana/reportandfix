@extends('layouts.app')

@section('title', 'Dashboard')
@section('deskripsi', 'Ringkasan laporan kerusakan fasilitas kampus.')

@section('content')

    {{-- Jumlah laporan per status --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-7">

        <div class="kartu kartu-isi col-span-2 lg:col-span-1">
            <p class="text-sm font-medium text-slate-500">Total laporan</p>
            <p class="mt-2 text-3xl font-bold text-navy-900">{{ $totalLaporan }}</p>
        </div>

        @foreach ($status as $s)
            <div class="kartu kartu-isi">
                <x-status :id="$s->id_status" :nama="$s->nama_status" />
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $jumlahPerStatus[$s->id_status] ?? 0 }}</p>
            </div>
        @endforeach

    </div>


    {{-- Laporan selesai: teknisi dan lama pengerjaan (Mulai Perbaikan sampai Selesai) --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Laporan selesai</h2>
                <p class="kartu-sub">Teknisi yang mengerjakan dan lama pengerjaan, dari Mulai Perbaikan sampai Selesai.</p>
            </div>
        </div>

        @if ($laporanSelesai->isEmpty())
            <x-kosong judul="Belum ada laporan selesai" pesan="Laporan yang selesai diperbaiki teknisi akan muncul di sini." />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Barang</th>
                            <th>Teknisi</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Lama</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporanSelesai as $item)
                            <tr>
                                <td class="font-medium whitespace-nowrap text-slate-900">{{ $item->nomor_tiket }}</td>
                                <td class="whitespace-nowrap">{{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }}</td>
                                <td class="whitespace-nowrap">{{ $item->teknisi->nama_user ?? '-' }}</td>
                                <td class="whitespace-nowrap">{{ $item->waktu_mulai?->translatedFormat('j M Y, H:i') ?? '-' }}</td>
                                <td class="whitespace-nowrap">{{ $item->waktu_selesai?->translatedFormat('j M Y, H:i') ?? '-' }}</td>
                                <td class="font-semibold whitespace-nowrap text-slate-900">
                                    @if ($item->lama_hari !== null)
                                        {{ number_format($item->lama_hari, 1, ',', '.') }} hari
                                        {{-- rincian jam/menit, berguna bila perbaikan kurang dari sehari --}}
                                        <span class="block text-xs font-normal text-slate-500">{{ $item->waktu_mulai->diffAsCarbonInterval($item->waktu_selesai)->forHumans(['parts' => 2]) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="font-semibold text-navy-700 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>


    {{-- Laporan terbaru --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Laporan terbaru</h2>
                <p class="kartu-sub">Lima laporan yang terakhir masuk.</p>
            </div>

            <a href="{{ route('admin.laporan.index') }}" class="tombol tombol-garis tombol-kecil">Semua laporan</a>
        </div>

        @if ($laporanTerbaru->isEmpty())
            <x-kosong judul="Belum ada laporan" pesan="Laporan dari pelapor akan muncul di sini." />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Barang</th>
                            <th>Pelapor</th>
                            <th>Masuk</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporanTerbaru as $item)
                            <tr>
                                <td class="font-medium whitespace-nowrap text-slate-900">{{ $item->nomor_tiket }}</td>
                                <td class="whitespace-nowrap">{{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }}</td>
                                <td class="whitespace-nowrap">{{ $item->user->nama_user }}</td>
                                <td class="whitespace-nowrap">{{ $item->created_at->translatedFormat('j M Y, H:i') }}</td>
                                <td><x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" /></td>
                                <td>
                                    <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="font-semibold text-navy-700 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
