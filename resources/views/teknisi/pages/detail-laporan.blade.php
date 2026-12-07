@extends('layouts.app')

@section('title', 'Tugas ' . $laporan->nomor_tiket)
@section('deskripsi', 'Detail kerusakan dan penanganan.')

@section('aksi')
    <a href="{{ route('teknisi.laporan') }}" class="tombol tombol-garis">
        <x-ikon nama="arrow-left" class="size-4" />
        Kembali
    </a>
@endsection

@section('content')

    <div class="grid items-start gap-6 lg:grid-cols-3">

        {{-- Kanan (di ponsel tampil paling atas): tindakan teknisi --}}
        <div class="order-first space-y-6 lg:order-last">
            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Penanganan</h2>
                    <x-status :id="$laporan->id_status" :nama="$laporan->statusLaporan->nama_status" />
                </div>

                <div class="kartu-isi space-y-3 text-sm">
                    @if ($laporan->id_status == 2)
                        {{-- Ditugaskan: teknisi menekan Mulai Perbaikan saat mulai bekerja --}}
                        <p class="text-slate-600">Tekan tombol di bawah saat Anda mulai memperbaiki. Waktunya dicatat sebagai awal pengerjaan.</p>

                        <form method="POST" action="{{ route('teknisi.laporan.mulai', $laporan->id_laporan) }}"
                            onsubmit="return confirm('Mulai perbaikan {{ $laporan->nomor_tiket }} sekarang?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="tombol tombol-utama w-full">
                                <x-ikon nama="wrench" class="size-4" />
                                Mulai Perbaikan
                            </button>
                        </form>

                    @elseif ($laporan->id_status == 3)
                        <p class="text-slate-600">
                            Sedang diproses sejak
                            <span class="font-semibold text-slate-900">{{ $waktuMulai?->translatedFormat('j M Y, H:i') ?? '-' }}</span>.
                        </p>
                        <p class="text-slate-500">Setelah selesai, unggah foto bukti perbaikan, atau tandai Tidak Selesai bila tidak bisa diperbaiki.</p>

                    @else
                        <p class="text-slate-600">Tugas ini sudah {{ strtolower($laporan->statusLaporan->nama_status) }}.</p>
                    @endif
                </div>
            </div>
        </div>


        {{-- Kiri: data laporan, deskripsi, foto, riwayat --}}
        <div class="space-y-6 lg:col-span-2">

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Informasi laporan</h2>
                    <x-prioritas :nilai="$laporan->prioritas" />
                </div>

                <dl class="kartu-isi grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Barang</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->barang->nama_lengkap ?? 'Lainnya (tidak terdaftar)' }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Kategori</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->kategori->nama_kategori }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Ruangan</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->ruangan->kode_ruangan }} - {{ $laporan->ruangan->nama_ruangan }}
                            <span class="block text-xs font-normal text-slate-500">{{ $laporan->ruangan->gedung->nama_gedung }}, lantai {{ $laporan->ruangan->lantai }}</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->user->nama_user }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Nomor tiket</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->nomor_tiket }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Masuk</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->created_at->translatedFormat('j M Y, H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Deskripsi kerusakan</h2>
                </div>

                <p class="kartu-isi text-sm whitespace-pre-line text-slate-700">{{ $laporan->deskripsi }}</p>
            </div>

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Foto</h2>
                </div>

                @if ($laporan->foto->isEmpty())
                    <x-kosong judul="Tidak ada foto" />
                @else
                    <div class="kartu-isi grid gap-4 sm:grid-cols-2">
                        @foreach ($laporan->foto as $foto)
                            <figure>
                                <a href="{{ asset('storage/' . $foto->path_file) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $foto->path_file) }}" alt="Foto {{ $foto->jenis }}" class="aspect-4/3 w-full rounded-lg border border-slate-200 object-cover">
                                </a>

                                <figcaption class="mt-2 text-xs text-slate-500">
                                    Foto {{ $foto->jenis }} · {{ $foto->created_at->translatedFormat('j M Y, H:i') }}
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Riwayat status</h2>
                </div>

                <ol class="kartu-isi space-y-5">
                    @foreach ($laporan->history as $riwayat)
                        <li class="relative border-l-2 border-slate-200 pl-4">
                            <span class="absolute top-1 -left-[5px] size-2 rounded-full bg-navy-600"></span>

                            <x-status :id="$riwayat->id_status" :nama="$riwayat->statusLaporan->nama_status" />

                            @if ($riwayat->catatan)
                                <p class="mt-1.5 text-sm text-slate-700">{{ $riwayat->catatan }}</p>
                            @endif

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $riwayat->created_at->translatedFormat('j M Y, H:i') }}
                                · {{ $riwayat->userPengubah->nama_user ?? 'Sistem' }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

    </div>

@endsection
