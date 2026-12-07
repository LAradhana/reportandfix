@extends('layouts.app')

@section('title', 'Daftar Tugas')
@section('deskripsi', 'Laporan yang ditugaskan kepada Anda dan belum selesai.')

@section('content')

    @if ($laporan->isEmpty())
        <div class="kartu">
            <x-kosong judul="Tidak ada tugas" pesan="Tugas dari admin akan muncul di sini." />
        </div>
    @else
        <p class="mb-3 text-sm text-slate-500">{{ $laporan->count() }} tugas · prioritas tinggi di atas</p>

        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($laporan as $item)
                @include('teknisi.partials.kartu-tugas')
            @endforeach
        </div>
    @endif

@endsection
