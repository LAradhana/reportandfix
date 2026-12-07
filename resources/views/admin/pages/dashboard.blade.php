@extends('layouts.app')

@section('title', 'Dashboard')

@section('judul')
    {{ $sapaan }}, {{ auth()->user()->nama_user }}
@endsection

@section('deskripsi')
    {{ now()->translatedFormat('l, j F Y') }}
@endsection

@section('aksi')
    <a href="{{ route('admin.laporan.masuk') }}" class="tombol tombol-utama">
        Periksa laporan masuk ({{ $jumlahPerStatus[1] ?? 0 }})
        <x-ikon nama="arrow-right" class="size-4" />
    </a>
@endsection

@section('content')

    @php
        // jumlah laporan untuk satu status; 0 bila belum ada
        $jumlah = fn ($idStatus) => $jumlahPerStatus[$idStatus] ?? 0;
    @endphp

    {{-- Perlu tindakan: yang menunggu admin --}}
    <div class="grid gap-3 sm:grid-cols-3 sm:gap-4">

        <a href="{{ route('admin.laporan.masuk') }}" class="kartu kartu-isi block border-l-4 border-l-navy-600 transition hover:bg-slate-50">
            <div class="flex items-start justify-between gap-2">
                <p class="text-sm font-medium text-slate-500">Menunggu pemeriksaan</p>
                <x-ikon nama="inbox" class="size-5 text-navy-600" />
            </div>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $jumlah(1) }}</p>
            <p class="mt-1 text-sm font-medium text-navy-700">Buka laporan masuk</p>
        </a>

        <div class="kartu kartu-isi border-l-4 border-l-navy-600">
            <div class="flex items-start justify-between gap-2">
                <p class="text-sm font-medium text-slate-500">Sedang dikerjakan</p>
                <x-ikon nama="wrench" class="size-5 text-navy-600" />
            </div>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $jumlah(2) + $jumlah(3) }}</p>
            <p class="mt-1 text-sm text-slate-500">
                <a href="{{ route('admin.laporan.index', ['status' => 2]) }}" class="hover:text-navy-700 hover:underline">Ditugaskan {{ $jumlah(2) }}</a>
                ·
                <a href="{{ route('admin.laporan.index', ['status' => 3]) }}" class="hover:text-navy-700 hover:underline">Diproses {{ $jumlah(3) }}</a>
            </p>
        </div>

        <a href="{{ route('admin.laporan.index', ['status' => 6]) }}" class="kartu kartu-isi block border-l-4 border-l-navy-600 transition hover:bg-slate-50">
            <div class="flex items-start justify-between gap-2">
                <p class="text-sm font-medium text-slate-500">Tidak selesai</p>
                <x-ikon nama="alert-triangle" class="size-5 text-navy-600" />
            </div>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $jumlah(6) }}</p>
            <p class="mt-1 text-sm font-medium text-navy-700">Tindak lanjuti</p>
        </a>

    </div>


    {{-- Ringkasan status: satu bar per status, urut sesuai alur; panjang bar = porsi dari total --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Ringkasan status</h2>
                <p class="kartu-sub">Jumlah laporan per status. Klik status untuk melihat daftarnya.</p>
            </div>

            <p class="text-sm text-slate-500"><span class="text-2xl font-bold text-navy-900">{{ $totalLaporan }}</span> laporan</p>
        </div>

        <div class="kartu-isi space-y-1">
            @foreach ($status as $s)
                @php
                    $n = $jumlah($s->id_status);
                    $persen = $totalLaporan > 0 ? round($n / $totalLaporan * 100) : 0;
                    $lebar = $n > 0 ? max($persen, 2) : 0; // bar tetap terlihat walau porsinya kecil
                @endphp

                {{-- Ponsel: nama dan angka di baris atas, bar selebar kartu di bawahnya.
                     Layar lebar (sm:): satu baris, nama | bar | angka. --}}
                <a href="{{ route('admin.laporan.index', ['status' => $s->id_status]) }}"
                    class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 gap-y-1.5 rounded-lg px-2 py-2 text-sm hover:bg-slate-50 sm:grid-cols-[7.5rem_minmax(0,1fr)_4.5rem] sm:py-1.5">
                    <span class="text-slate-700">{{ $s->nama_status }}</span>
                    <span class="col-span-2 row-start-2 h-2 rounded-full bg-slate-100 sm:col-span-1 sm:col-start-2 sm:row-start-1">
                        <span class="block h-2 rounded-full bg-navy-600" style="width: {{ $lebar }}%"></span>
                    </span>
                    <span class="text-right text-slate-500 sm:col-start-3"><span class="font-semibold text-slate-900">{{ $n }}</span> · {{ $persen }}%</span>
                </a>
            @endforeach
        </div>
    </div>


    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Laporan terbaru --}}
        <div class="kartu lg:col-span-2">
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
                <ul class="divide-y divide-slate-100">
                    @foreach ($laporanTerbaru as $item)
                        <li>
                            <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50">
                                <span class="min-w-0">
                                    <span class="block font-semibold text-slate-900">{{ $item->nomor_tiket }}</span>
                                    <span class="block truncate text-sm text-slate-500">
                                        {{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }} · {{ $item->user->nama_user }} · {{ $item->created_at->diffForHumans() }}
                                    </span>
                                </span>
                                <x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" class="shrink-0" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Ketersediaan teknisi: tugas aktif dibanding batas (BR-04) --}}
        <div class="kartu">
            <div class="kartu-kepala">
                <div>
                    <h2 class="kartu-judul">Ketersediaan teknisi</h2>
                    <p class="kartu-sub">Tugas aktif, maksimal {{ $maksTugas }} per teknisi.</p>
                </div>
            </div>

            <ul class="kartu-isi space-y-4">
                @forelse ($teknisi as $t)
                    <li>
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="truncate font-medium text-slate-800">{{ $t->nama_user }}</span>
                            <span class="shrink-0 text-slate-500">{{ $t->tugas_aktif_count }}/{{ $maksTugas }}</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-navy-600" style="width: {{ min(100, round($t->tugas_aktif_count / $maksTugas * 100)) }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada akun teknisi. Ubah peran akun di Data Akun.</li>
                @endforelse
            </ul>

            <div class="border-t border-slate-100 px-5 py-3">
                <a href="{{ route('admin.akun.index') }}" class="text-sm font-semibold text-navy-700 hover:underline">Lihat kinerja di Data Akun</a>
            </div>
        </div>

    </div>


    {{-- Laporan selesai: teknisi dan lama pengerjaan (Mulai Perbaikan sampai Selesai) --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Laporan selesai</h2>
                <p class="kartu-sub">Teknisi yang mengerjakan dan lama pengerjaan, dari Mulai Perbaikan sampai Selesai.</p>
            </div>

            @if ($rataLamaHari !== null)
                <p class="text-sm text-slate-500">Rata-rata <span class="font-semibold text-slate-900">{{ number_format($rataLamaHari, 1, ',', '.') }} hari</span></p>
            @endif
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

@endsection
