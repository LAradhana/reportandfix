@extends('layouts.app')

@section('title', 'Data Barang')
@section('deskripsi', 'Barang per ruangan, muncul di dropdown form lapor. Barang yang masih punya laporan aktif tidak bisa ditandai dihapus.')

{{-- induk untuk tombol Back: kategori → ruangan → Data Barang (tanpa ruangan) → Beranda --}}
@if ($kategoriDipilih)
    @section('induk', route('admin.barang.index', ['ruangan' => $ruanganDipilih->id_ruangan]))
@elseif ($ruanganDipilih)
    @section('induk', route('admin.barang.index'))
@endif

@section('content')

    {{-- Form tambah barang (satu atau banyak sekaligus) --}}
    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Tambah barang</h2>
                <p class="kartu-sub">Isi jumlah lebih dari 1 untuk menambah banyak sekaligus; nomor urut otomatis melanjutkan nomor terakhir.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.barang.store') }}" class="kartu-isi grid items-start gap-4 sm:grid-cols-2 xl:grid-cols-[1.5fr_1fr_1.2fr_0.7fr_auto]">
            @csrf

            <div>
                <label for="id_ruangan" class="label">Ruangan</label>
                <select id="id_ruangan" name="id_ruangan" class="isian" required>
                    <option value="">Pilih ruangan</option>
                    @foreach ($ruangan as $r)
                        <option value="{{ $r->id_ruangan }}" @selected(old('id_ruangan', $ruanganDipilih?->id_ruangan) == $r->id_ruangan)>
                            {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>
                @error('id_ruangan') <p class="galat">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori bisa ditambah (+) atau dihapus (−) langsung dari dropdown ini; "Lainnya" tetap --}}
            <x-pilihan-kelola
                name="id_kategori"
                label="Kategori"
                :pilihan="$kategori->pluck('nama_kategori', 'id_kategori')->all()"
                :terpilih="old('id_kategori', $kategoriDipilih?->id_kategori)"
                :url-tambah="route('admin.kategori.store')"
                :url-hapus="route('admin.kategori.destroy', '__ID__')"
                kosong="Pilih kategori"
                placeholder-baru="Nama kategori baru"
                :tetap="$kategori->where('nama_kategori', 'Lainnya')->pluck('id_kategori')->all()"
            />

            <div>
                <label for="nama_barang" class="label">Nama barang</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Meja" maxlength="50" class="isian" required>
                @error('nama_barang') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jumlah" class="label">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="100" class="isian" required>
                @error('jumlah') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2 xl:col-span-1 xl:pt-6.5">
                <button type="submit" class="tombol tombol-utama w-full">
                    <x-ikon nama="plus" class="size-4" />
                    Tambah
                </button>
            </div>
        </form>
    </div>


    {{-- Daftar barang bertingkat: ruangan → kategori → kelompok nama barang → nomor --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Daftar barang</h2>
                <p class="kartu-sub">
                    @if ($ruanganDipilih)
                        {{ $jumlahPerKategori->sum() }} barang di {{ $ruanganDipilih->kode_ruangan }}
                    @else
                        Pilih ruangan, lalu kategori, untuk melihat barangnya.
                    @endif
                </p>
            </div>

            {{-- 1. Pilih ruangan (halaman dimuat ulang dengan ?ruangan=...) --}}
            <form method="GET" action="{{ route('admin.barang.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                <label for="filter-ruangan" class="text-sm text-slate-600">Ruangan</label>

                <select id="filter-ruangan" name="ruangan" class="isian min-w-0 flex-1 py-1.5 sm:w-auto sm:flex-none" onchange="this.form.submit()">
                    <option value="">Pilih ruangan</option>
                    @foreach ($ruangan as $r)
                        <option value="{{ $r->id_ruangan }}" @selected($ruanganDipilih?->id_ruangan == $r->id_ruangan)>
                            {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>

                <noscript><button type="submit" class="tombol tombol-garis tombol-kecil">Tampilkan</button></noscript>
            </form>
        </div>

        @if (! $ruanganDipilih)
            <x-kosong judul="Pilih ruangan dulu" pesan="Barang ditampilkan per ruangan, lalu per kategori, supaya daftarnya tidak terlalu panjang." />
        @else

            {{-- 2. Kartu kategori beserta jumlah barangnya --}}
            <div class="kartu-isi">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
                    @foreach ($kategori as $k)
                        @php $jumlah = $jumlahPerKategori[$k->id_kategori] ?? 0; @endphp

                        {{-- pindah antarkategori (data-ganti) tidak menambah langkah riwayat --}}
                        <a href="{{ route('admin.barang.index', ['ruangan' => $ruanganDipilih->id_ruangan, 'kategori' => $k->id_kategori]) }}"
                            @if ($kategoriDipilih) data-ganti @endif
                            @class([
                                'rounded-lg border px-4 py-3 transition',
                                'border-navy-600 bg-navy-50 ring-2 ring-navy-100' => $kategoriDipilih?->id_kategori == $k->id_kategori,
                                'border-slate-200 hover:border-navy-200 hover:bg-slate-50' => $kategoriDipilih?->id_kategori != $k->id_kategori,
                            ])>
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $k->nama_kategori }}</p>
                            <p @class(['mt-0.5 text-xs', 'text-slate-500' => $jumlah > 0, 'text-slate-400' => $jumlah == 0])>{{ $jumlah }} barang</p>
                        </a>
                    @endforeach
                </div>

                @unless ($kategoriDipilih)
                    <p class="mt-4 text-sm text-slate-500">Pilih salah satu kategori untuk melihat barangnya.</p>
                @endunless
            </div>

            {{-- 3. Barang kategori itu, dikelompokkan per nama; dibuka untuk melihat nomornya --}}
            @if ($kategoriDipilih)
                @if ($kelompokBarang->isEmpty())
                    <div class="border-t border-slate-200">
                        <x-kosong judul="Belum ada barang" pesan="Belum ada barang {{ $kategoriDipilih->nama_kategori }} di {{ $ruanganDipilih->kode_ruangan }}. Tambahkan lewat form di atas." />
                    </div>
                @else
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-3">
                        <p class="text-sm font-semibold text-slate-900">{{ $kategoriDipilih->nama_kategori }} di {{ $ruanganDipilih->kode_ruangan }}</p>

                        <div class="flex items-center gap-2">
                            <label for="urutan-nomor" class="text-sm text-slate-600">Urutan nomor</label>

                            <select id="urutan-nomor" class="isian w-auto py-1.5">
                                <option value="naik">Kecil ke besar</option>
                                <option value="turun">Besar ke kecil</option>
                            </select>
                        </div>
                    </div>

                    @foreach ($kelompokBarang as $namaBarang => $daftar)
                        @php $aktif = $daftar->sum('laporan_aktif_count'); @endphp

                        <details class="group border-t border-slate-200">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50 [&::-webkit-details-marker]:hidden">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $namaBarang }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $daftar->count() }} unit ·
                                        {{ $daftar->count() > 1 ? 'nomor ' . $daftar->min('nomor_urut') . '–' . $daftar->max('nomor_urut') : 'nomor ' . $daftar->first()->nomor_urut }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if ($aktif > 0)
                                        <span class="badge badge-kuning">{{ $aktif }} sedang dilaporkan</span>
                                    @endif

                                    <x-ikon nama="chevron-down" class="size-4 text-slate-400 transition group-open:rotate-180" />
                                </div>
                            </summary>

                            <div class="overflow-x-auto border-t border-slate-100">
                                <table class="tabel">
                                    <thead>
                                        <tr>
                                            <th>Barang</th>
                                            <th>Laporan aktif</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>

                                    <tbody data-nomor-barang>
                                        @foreach ($daftar as $item)
                                            <tr data-nomor="{{ $item->nomor_urut }}">
                                                <td class="font-medium text-slate-900">{{ $item->nama_lengkap }}</td>

                                                <td>{{ $item->laporan_aktif_count }}</td>

                                                <td>
                                                    @if ($item->laporan_aktif_count > 0)
                                                        <span class="badge badge-kuning">Sedang dilaporkan</span>
                                                    @else
                                                        <form method="POST" action="{{ route('admin.barang.destroy', $item->id_barang) }}"
                                                            onsubmit="return confirm(@js("Tandai {$item->nama_lengkap} di {$ruanganDipilih->kode_ruangan} sebagai dihapus?"))">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="tombol tombol-kecil border border-red-200 bg-white text-red-700 hover:bg-red-50">Tandai dihapus</button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </details>
                    @endforeach
                @endif
            @endif
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        // Urutan nomor: susun ulang baris tiap kelompok barang tanpa memuat ulang halaman
        const urutanNomor = document.getElementById('urutan-nomor');

        if (urutanNomor) {
            urutanNomor.addEventListener('change', function () {
                const arah = urutanNomor.value === 'turun' ? -1 : 1;

                document.querySelectorAll('[data-nomor-barang]').forEach(function (badan) {
                    const baris = Array.from(badan.rows);

                    baris.sort(function (a, b) {
                        return (a.dataset.nomor - b.dataset.nomor) * arah;
                    });

                    badan.append(...baris);
                });
            });
        }
    </script>
@endpush
