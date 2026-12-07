@extends('layouts.app')

@section('title', 'Riwayat')
@section('deskripsi', 'Laporan yang sudah Anda selesaikan atau tandai tidak selesai.')

@section('content')

    @if ($laporan->isEmpty())
        <div class="kartu">
            <x-kosong judul="Belum ada riwayat" pesan="Laporan yang selesai atau tidak selesai akan muncul di sini." />
        </div>
    @else
        <p class="mb-3 text-sm text-slate-500">{{ $laporan->count() }} laporan · terbaru di atas</p>

        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($laporan as $item)
                @include('teknisi.partials.kartu-tugas')
            @endforeach
        </div>
    @endif

@endsection
