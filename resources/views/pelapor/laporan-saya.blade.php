@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('deskripsi', 'Lihat dan pantau laporan yang telah Anda kirim. Ketuk laporan untuk melihat riwayatnya.')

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
                    @php
                        // alasan tidak selesai disimpan di riwayat terakhir berstatus Tidak Selesai
                        $alasanTidakSelesai = $item->id_status == 6
                            ? \Illuminate\Support\Str::after($item->history->where('id_status', 6)->last()?->catatan, 'Tidak selesai: ')
                            : null;
                    @endphp

                    {{-- Satu laporan = satu dropdown; id dipakai tautan lonceng (#laporan-ID) --}}
                    <details id="laporan-{{ $item->id_laporan }}" class="group scroll-mt-20">
                        <summary class="flex cursor-pointer list-none flex-col gap-3 px-5 py-4 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between [&::-webkit-details-marker]:hidden">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-slate-500">{{ $item->nomor_tiket }}</p>

                                <p class="mt-0.5 font-semibold text-slate-900">
                                    {{ $item->barang->nama_lengkap ?? 'Lainnya' }} · {{ $item->ruangan->kode_ruangan }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $item->kategori->nama_kategori }} · {{ $item->created_at->translatedFormat('j M Y, H:i') }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-3 sm:justify-end">
                                <x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" />
                                <x-ikon nama="chevron-down" class="size-5 text-slate-400 transition group-open:rotate-180" />
                            </div>
                        </summary>

                        <div class="space-y-4 bg-slate-50/60 px-5 pt-1 pb-5 text-sm">

                            @if ($item->id_status == 5 && $item->alasan_penolakan)
                                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                                    <p class="font-semibold">Alasan penolakan</p>
                                    <p class="mt-1 whitespace-pre-line">{{ $item->alasan_penolakan }}</p>
                                </div>
                            @endif

                            @if ($alasanTidakSelesai)
                                <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 text-orange-800">
                                    <p class="font-semibold">Alasan tidak selesai</p>
                                    <p class="mt-1 whitespace-pre-line">{{ $alasanTidakSelesai }}</p>
                                    <p class="mt-2 text-xs">Admin sudah diberi tahu dan akan menindaklanjuti.</p>
                                </div>
                            @endif

                            {{-- catatan pemeriksaan admin, hanya bila admin memilih menampilkannya --}}
                            @if ($item->tampilkan_catatan && $item->catatan_pemeriksaan)
                                <div class="rounded-lg bg-navy-50 px-4 py-3 text-navy-900">
                                    <p class="font-semibold">Catatan admin</p>
                                    <p class="mt-1 whitespace-pre-line">{{ $item->catatan_pemeriksaan }}</p>
                                </div>
                            @endif

                            @if ($item->teknisi)
                                <dl class="grid grid-cols-2 gap-3">
                                    <div>
                                        <dt class="text-slate-500">Teknisi</dt>
                                        <dd class="mt-0.5 font-medium text-slate-900">{{ $item->teknisi->nama_user }}</dd>
                                    </div>

                                    <div>
                                        <dt class="text-slate-500">Prioritas</dt>
                                        <dd class="mt-0.5"><x-prioritas :nilai="$item->prioritas" /></dd>
                                    </div>
                                </dl>
                            @endif

                            <div>
                                <p class="text-slate-500">Deskripsi</p>
                                <p class="mt-0.5 whitespace-pre-line text-slate-700">{{ $item->deskripsi }}</p>
                            </div>

                            @if ($item->foto->isNotEmpty())
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ($item->foto as $foto)
                                        <figure>
                                            <a href="{{ asset('storage/' . $foto->path_file) }}" target="_blank" rel="noopener">
                                                <img src="{{ asset('storage/' . $foto->path_file) }}" alt="Foto {{ $foto->jenis }}" loading="lazy"
                                                    class="aspect-4/3 w-full rounded-lg border border-slate-200 object-cover">
                                            </a>
                                            <figcaption class="mt-1 text-xs text-slate-500">Foto {{ $foto->jenis }}</figcaption>
                                        </figure>
                                    @endforeach
                                </div>
                            @endif

                            <div>
                                <p class="mb-3 font-semibold text-slate-900">Riwayat status</p>

                                <ol class="space-y-4">
                                    @foreach ($item->history as $riwayat)
                                        <li class="relative border-l-2 border-slate-200 pl-4">
                                            <span class="absolute top-1 -left-[5px] size-2 rounded-full bg-navy-600"></span>

                                            <x-status :id="$riwayat->id_status" :nama="$riwayat->statusLaporan->nama_status" />

                                            @if ($riwayat->catatan)
                                                <p class="mt-1.5 text-slate-700">{{ $riwayat->catatan }}</p>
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
                    </details>
                @endforeach
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        // Tautan dari lonceng/email (#laporan-ID) langsung membuka laporan yang dimaksud
        function bukaLaporanDituju() {
            const laporan = document.getElementById(location.hash.slice(1));

            if (laporan && laporan.tagName === 'DETAILS') {
                laporan.open = true;
                laporan.scrollIntoView({ block: 'start' });
            }
        }

        bukaLaporanDituju();
        window.addEventListener('hashchange', bukaLaporanDituju);
    </script>
@endpush
