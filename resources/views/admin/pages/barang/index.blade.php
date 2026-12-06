@extends('layouts.app')

@section('title', 'Data Barang')
@section('deskripsi', 'Barang per ruangan, muncul di dropdown form lapor. Barang yang masih punya laporan aktif tidak bisa ditandai dihapus.')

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
                        <option value="{{ $r->id_ruangan }}" @selected(old('id_ruangan', $filterRuangan) == $r->id_ruangan)>
                            {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>
                @error('id_ruangan') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="id_kategori" class="label">Kategori</label>
                <select id="id_kategori" name="id_kategori" class="isian" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(old('id_kategori') == $k->id_kategori)>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <p class="galat">{{ $message }}</p> @enderror
            </div>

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


    {{-- Daftar barang + filter per ruangan --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Daftar barang</h2>
                <p class="kartu-sub">{{ $barang->count() }} barang ditampilkan</p>
            </div>

            <form method="GET" action="{{ route('admin.barang.index') }}" class="flex items-center gap-2">
                <label for="filter-ruangan" class="text-sm text-slate-600">Ruangan</label>

                <select id="filter-ruangan" name="ruangan" class="isian w-auto py-1.5" onchange="this.form.submit()">
                    <option value="">Semua ruangan</option>
                    @foreach ($ruangan as $r)
                        <option value="{{ $r->id_ruangan }}" @selected($filterRuangan == $r->id_ruangan)>
                            {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>

                <noscript><button type="submit" class="tombol tombol-garis tombol-kecil">Tampilkan</button></noscript>
            </form>
        </div>

        @if ($barang->isEmpty())
            <x-kosong judul="Belum ada barang" pesan="Tambahkan barang lewat form di atas." />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Ruangan</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Laporan aktif</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($barang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->ruangan->kode_ruangan }}</td>

                                <td class="font-medium text-slate-900">{{ $item->nama_lengkap }}</td>

                                <td><span class="badge badge-abu">{{ $item->kategori->nama_kategori }}</span></td>

                                <td>{{ $item->laporan_aktif_count }}</td>

                                <td>
                                    @if ($item->laporan_aktif_count > 0)
                                        <span class="badge badge-kuning">Sedang dilaporkan</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.barang.destroy', $item->id_barang) }}"
                                            onsubmit="return confirm(@js("Tandai {$item->nama_lengkap} di {$item->ruangan->kode_ruangan} sebagai dihapus?"))">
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
        @endif
    </div>

@endsection
