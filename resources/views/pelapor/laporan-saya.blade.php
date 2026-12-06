@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('deskripsi', 'Lihat dan pantau laporan yang telah Anda kirim.')

@section('aksi')
    <a href="{{ route('pelapor.form-laporan') }}" class="tombol tombol-utama">
        <x-ikon nama="plus" class="size-4" />
        Buat Laporan
    </a>
@endsection

@section('content')

    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Riwayat laporan</h2>
                <p class="kartu-sub">{{ $laporan->count() }} laporan</p>
            </div>
        </div>

        @if ($laporan->isEmpty())
            <x-kosong judul="Belum ada laporan" pesan="Laporan yang Anda kirim akan muncul di sini.">
                <a href="{{ route('pelapor.form-laporan') }}" class="tombol tombol-utama mt-4">Buat laporan pertama</a>
            </x-kosong>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($laporan as $item)
                    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500">{{ $item->nomor_tiket }}</p>

                            <p class="mt-0.5 font-semibold text-slate-900">
                                {{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }}
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $item->kategori->nama_kategori }} · {{ $item->created_at->translatedFormat('j M Y, H:i') }}
                            </p>

                            {{-- catatan pemeriksaan admin, hanya bila admin memilih menampilkannya --}}
                            @if ($item->tampilkan_catatan && $item->catatan_pemeriksaan)
                                <p class="mt-2 rounded-lg bg-navy-50 px-3 py-2 text-sm whitespace-pre-line text-navy-900"><span class="font-semibold">Catatan admin:</span> {{ $item->catatan_pemeriksaan }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            <x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" />

                            <a href="{{ route('pelapor.detail-laporan', $item->id_laporan) }}" class="tombol tombol-garis tombol-kecil">Lihat detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

@endsection
