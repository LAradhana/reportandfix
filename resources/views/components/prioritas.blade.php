{{--
    Badge prioritas laporan (diisi admin saat menugaskan teknisi).
    Contoh: <x-prioritas :nilai="$laporan->prioritas" />
--}}
@props(['nilai'])

@php
    $warna = match ($nilai) {
        'tinggi' => 'badge-merah',
        'sedang' => 'badge-kuning',
        'rendah' => 'badge-hijau',
        default => null,
    };
@endphp

@if ($warna)
    <span {{ $attributes->class(['badge', $warna]) }}>{{ ucfirst($nilai) }}</span>
@else
    <span {{ $attributes->class(['text-slate-400']) }}>—</span>
@endif
