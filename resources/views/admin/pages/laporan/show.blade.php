@extends('layouts.app')

@section('title', 'Laporan ' . $laporan->nomor_tiket)
@section('deskripsi', 'Detail laporan, foto, dan riwayat status.')

@section('aksi')
    <a href="{{ route('admin.laporan.index') }}" class="tombol tombol-garis">
        <x-ikon nama="arrow-left" class="size-4" />
        Kembali
    </a>
@endsection

@section('content')

    <div class="grid items-start gap-6 lg:grid-cols-3">

        {{-- Kiri: data laporan, deskripsi, foto --}}
        <div class="space-y-6 lg:col-span-2">

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Informasi laporan</h2>
                    <x-status :id="$laporan->id_status" :nama="$laporan->statusLaporan->nama_status" />
                </div>

                <dl class="kartu-isi grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Nomor tiket</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $laporan->nomor_tiket }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Masuk</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->created_at->translatedFormat('l, j F Y, H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Barang</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->barang->nama_lengkap ?? 'Lainnya (tidak terdaftar)' }}
                            @if ($laporan->barang?->trashed())
                                <span class="badge badge-abu ml-1">Ditandai dihapus</span>
                            @endif
                        </dd>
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
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->user->nama_user }}
                            <span class="block text-xs font-normal text-slate-500">{{ $laporan->user->email }}</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Prioritas</dt>
                        <dd class="mt-0.5"><x-prioritas :nilai="$laporan->prioritas" /></dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Teknisi</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->teknisi->nama_user ?? 'Belum ditugaskan' }}</dd>
                    </div>
                </dl>

                @if ($laporan->alasan_penolakan)
                    <div class="mx-5 mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Alasan penolakan</p>
                        <p class="mt-1">{{ $laporan->alasan_penolakan }}</p>
                    </div>
                @endif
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
        </div>


        {{-- Kanan: riwayat status --}}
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

@endsection
