@extends('admin.layouts.app')

@section('title', 'Data Barang')

@section('content')

    @push('styles')
        {{-- Pakai gaya tabel yang sama dengan halaman Daftar Laporan --}}
        @vite('resources/css/admin/laporan.css')
    @endpush

    <div class="admin-page">

        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    Admin
                </div>

                <h1>Data Barang</h1>

                <p>
                    Barang per ruangan, muncul di dropdown form lapor. Isi jumlah lebih dari 1 untuk menambah
                    banyak sekaligus; nomor urut otomatis melanjutkan nomor terakhir.
                </p>
            </div>

            <div class="page-badge">
                <span>📦</span>
                {{ $barang->count() }}
            </div>
        </div>


        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif


        {{-- Form tambah barang (satu atau banyak sekaligus) --}}
        <div class="form-card">
            <form class="inline-form" method="POST" action="{{ route('admin.barang.store') }}">
                @csrf

                <select name="id_ruangan" required>
                    <option value="">Pilih ruangan</option>
                    @foreach ($ruangan as $r)
                        <option value="{{ $r->id_ruangan }}" @selected(old('id_ruangan', $filterRuangan) == $r->id_ruangan)>
                            {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>

                <select name="id_kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(old('id_kategori') == $k->id_kategori)>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Nama, mis. Meja" maxlength="50" required>

                <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" placeholder="Jumlah" min="1" max="100" required>

                <button type="submit">Tambah Barang</button>
            </form>

            @if ($errors->any())
                <div class="field-error">
                    @foreach ($errors->all() as $pesan)
                        <div>{{ $pesan }}</div>
                    @endforeach
                </div>
            @endif
        </div>


        {{-- Filter per ruangan --}}
        <form class="inline-form" method="GET" action="{{ route('admin.barang.index') }}" style="margin-bottom: 16px;">
            <span>Tampilkan:</span>

            <select name="ruangan" onchange="this.form.submit()">
                <option value="">Semua ruangan</option>
                @foreach ($ruangan as $r)
                    <option value="{{ $r->id_ruangan }}" @selected($filterRuangan == $r->id_ruangan)>
                        {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                    </option>
                @endforeach
            </select>

            <noscript><button type="submit">Tampilkan</button></noscript>
        </form>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>RUANGAN</th>
                        <th>BARANG</th>
                        <th>KATEGORI</th>
                        <th>LAPORAN AKTIF</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barang as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $item->ruangan->kode_ruangan }}</td>

                            <td><strong>{{ $item->nama_lengkap }}</strong></td>

                            <td>
                                <span class="category-badge">{{ $item->kategori->nama_kategori }}</span>
                            </td>

                            <td>{{ $item->laporan_aktif_count }}</td>

                            <td>
                                @if ($item->laporan_aktif_count > 0)
                                    <span class="status-badge status-processing">Sedang dilaporkan</span>
                                @else
                                    <form class="inline-form" method="POST" action="{{ route('admin.barang.destroy', $item->id_barang) }}"
                                        onsubmit="return confirm(@js("Tandai {$item->nama_lengkap} di {$item->ruangan->kode_ruangan} sebagai dihapus?"))">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">Tandai dihapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada barang.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection
