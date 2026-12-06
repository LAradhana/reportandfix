@extends('pelapor.layouts.app')

@section('title', 'Laporan Saya')

@push('styles')
    @vite('resources/css/pelapor/laporan-saya.css')
@endpush

@section('content')

    <main class="laporan-container">

        <!-- Header -->
        <section class="laporan-header">

            <h1>Laporan Saya</h1>

            <p>
                Lihat dan pantau laporan yang telah Anda kirim.
            </p>

            <div class="laporan-count">
                <span>▣</span>
                <strong>{{ $laporan->count() }}</strong>
                <span>Laporan</span>
            </div>

            <a href="{{ route('pelapor.form-laporan') }}" class="btn-detail btn-lapor">
                + Buat Laporan
            </a>

        </section>

        @if (session('success'))
            <div class="flash-sukses">{{ session('success') }}</div>
        @endif


        <!-- Status Legend -->
        <div class="status-legend">

            <span>
                <i class="dot waiting"></i>
                Menunggu
            </span>

            <span>
                <i class="dot processing"></i>
                Sedang Diproses
            </span>

            <span>
                <i class="dot completed"></i>
                Selesai
            </span>

        </div>


        <!-- Daftar Laporan -->
        <section class="laporan-list">


            <!-- Laporan 1 -->
            @forelse ($laporan as $index => $item)
                <article class="laporan-card processing-card">

                    <div class="laporan-number">
                        {{ $index + 1 }}
                    </div>


                    <div class="laporan-info">

                        <h2>
                            {{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }}
                        </h2>

                        <div class="laporan-meta">

                            <span class="kategori">
                                {{ $item->kategori->nama_kategori }}
                            </span>

                            <span>
                                {{ $item->nomor_tiket }}
                            </span>

                            <span>
                                {{ $item->created_at->translatedFormat('j M Y, H:i') }}
                            </span>

                        </div>

                    </div>


                    <div class="laporan-action">
                        @php
                            $statusKey = match ($item->id_status) {
                                1 => 'waiting',
                                2 => 'postponed',
                                3 => 'rejected',
                                4 => 'accepted',
                                5 => 'processing',
                                6 => 'completed',
                                default => 'unknown',
                            };
                        @endphp

                        <td>
                            <span class="status-pill status-{{ $statusKey }}">
                                ● {{ $item->statusLaporan->nama_status }}
                            </span>
                        </td>

                        <a href="{{ route('pelapor.detail-laporan', $item->id_laporan) }}" class="btn-detail">
                            Lihat Detail
                        </a>

                    </div>

                </article>
            @empty
            @endforelse


        </section>

    </main>

@endsection
