@extends('layouts.app')

@section('title', 'Data Ruangan')
@section('deskripsi', 'Ruangan di sini muncul di dropdown form lapor. Gedung diambil dari data awal. Ruangan yang sudah punya laporan tidak bisa dihapus.')

@section('content')

    {{-- Form tambah ruangan --}}
    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Tambah ruangan</h2>
                <p class="kartu-sub">Kode ruangan harus unik, mis. A-202.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.ruangan.store') }}" class="kartu-isi grid items-start gap-4 sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1.5fr_0.7fr_auto]">
            @csrf

            <div>
                <label for="id_gedung" class="label">Gedung</label>
                <select id="id_gedung" name="id_gedung" class="isian" required>
                    <option value="">Pilih gedung</option>
                    @foreach ($gedung as $g)
                        <option value="{{ $g->id_gedung }}" @selected(old('id_gedung') == $g->id_gedung)>
                            {{ $g->kode_gedung }} - {{ $g->nama_gedung }}
                        </option>
                    @endforeach
                </select>
                @error('id_gedung') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="kode_ruangan" class="label">Kode ruangan</label>
                <input type="text" id="kode_ruangan" name="kode_ruangan" value="{{ old('kode_ruangan') }}" placeholder="A-202" maxlength="20" class="isian" required>
                @error('kode_ruangan') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nama_ruangan" class="label">Nama ruangan</label>
                <input type="text" id="nama_ruangan" name="nama_ruangan" value="{{ old('nama_ruangan') }}" placeholder="Ruang Kuliah" maxlength="100" class="isian" required>
                @error('nama_ruangan') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="lantai" class="label">Lantai</label>
                <input type="number" id="lantai" name="lantai" value="{{ old('lantai') }}" placeholder="2" min="1" max="20" class="isian" required>
                @error('lantai') <p class="galat">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2 lg:col-span-1 lg:pt-6.5">
                <button type="submit" class="tombol tombol-utama w-full">
                    <x-ikon nama="plus" class="size-4" />
                    Tambah
                </button>
            </div>
        </form>
    </div>


    {{-- Daftar ruangan --}}
    <div class="kartu mt-6">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Daftar ruangan</h2>
                <p class="kartu-sub">{{ $ruangan->count() }} ruangan terdaftar</p>
            </div>
        </div>

        @if ($ruangan->isEmpty())
            <x-kosong judul="Belum ada ruangan" pesan="Tambahkan ruangan lewat form di atas." />
        @else
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama ruangan</th>
                            <th>Gedung</th>
                            <th>Lantai</th>
                            <th>Barang</th>
                            <th>Laporan</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($ruangan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="font-medium text-slate-900">{{ $item->kode_ruangan }}</td>

                                <td>{{ $item->nama_ruangan }}</td>

                                <td>{{ $item->gedung->nama_gedung }}</td>

                                <td>{{ $item->lantai }}</td>

                                <td>
                                    <a href="{{ route('admin.barang.index', ['ruangan' => $item->id_ruangan]) }}" class="font-semibold text-navy-700 hover:underline">
                                        {{ $item->barang_count }} barang
                                    </a>
                                </td>

                                <td>{{ $item->laporan_count }}</td>

                                <td>
                                    @if ($item->laporan_count > 0)
                                        <span class="badge badge-abu">Dipakai</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.ruangan.destroy', $item->id_ruangan) }}"
                                            onsubmit="return confirm(@js("Hapus ruangan {$item->kode_ruangan} beserta {$item->barang_count} barangnya?"))">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="tombol tombol-kecil border border-red-200 bg-white text-red-700 hover:bg-red-50">Hapus</button>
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
