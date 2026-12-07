@extends('layouts.app')

@section('title', 'Dashboard')
@section('deskripsi', 'Ringkasan tugas perbaikan Anda.')

@section('content')

    {{-- Slot dan jumlah laporan per status --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">

        <div class="kartu kartu-isi col-span-2 lg:col-span-1">
            <p class="text-sm font-medium text-slate-500">Slot tugas aktif</p>
            <p class="mt-2 text-3xl font-bold text-navy-900">{{ $slotTerpakai }}<span class="text-lg text-slate-400">/{{ $maksTugas }}</span></p>
            <p class="mt-1 text-xs text-slate-500">
                {{ $slotTerpakai >= $maksTugas ? 'Penuh. Selesaikan tugas agar bisa menerima tugas baru.' : 'Masih bisa menerima tugas baru.' }}
            </p>
        </div>

        @foreach ([2 => 'Ditugaskan', 3 => 'Diproses', 4 => 'Selesai', 6 => 'Tidak Selesai'] as $id => $nama)
            <div class="kartu kartu-isi">
                <x-status :id="$id" :nama="$nama" />
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $jumlahPerStatus[$id] ?? 0 }}</p>
            </div>
        @endforeach

    </div>


    {{-- Tugas aktif --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Tugas aktif</h2>
                <p class="kartu-sub">Prioritas tinggi di atas.</p>
            </div>

            <a href="{{ route('teknisi.laporan') }}" class="tombol tombol-garis tombol-kecil">Daftar tugas</a>
        </div>

        @if ($tugasAktif->isEmpty())
            <x-kosong judul="Tidak ada tugas aktif" pesan="Tugas dari admin akan muncul di sini." />
        @else
            <div class="kartu-isi grid gap-3 md:grid-cols-2">
                @foreach ($tugasAktif as $item)
                    @include('teknisi.partials.kartu-tugas')
                @endforeach
            </div>
        @endif
    </div>

@endsection
