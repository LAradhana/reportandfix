{{--
    Badge status laporan dengan warna tetap per status.
    Contoh: <x-status :id="$laporan->id_status" :nama="$laporan->statusLaporan->nama_status" />
--}}
@props(['id', 'nama'])

@php
    $warna = match ((int) $id) {
        1 => 'badge-biru',   // Dilaporkan
        2 => 'badge-ungu',   // Ditugaskan
        3 => 'badge-kuning', // Diproses
        4 => 'badge-hijau',  // Selesai
        5 => 'badge-merah',  // Ditolak
        6 => 'badge-oranye', // Tidak Selesai
        default => 'badge-abu',
    };
@endphp

<span {{ $attributes->class(['badge', $warna]) }}>{{ $nama }}</span>
