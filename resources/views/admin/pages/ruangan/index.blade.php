@extends('admin.layouts.app')

@section('title', 'Data Ruangan')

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

                <h1>Data Ruangan</h1>

                <p>
                    Ruangan di sini muncul di dropdown form lapor. Gedung diambil dari data awal.
                    Ruangan yang sudah punya laporan tidak bisa dihapus.
                </p>
            </div>

            <div class="page-badge">
                <span>🚪</span>
                {{ $ruangan->count() }}
            </div>
        </div>


        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif


        {{-- Form tambah ruangan --}}
        <div class="form-card">
            <form class="inline-form" method="POST" action="{{ route('admin.ruangan.store') }}">
                @csrf

                <select name="id_gedung" required>
                    <option value="">Pilih gedung</option>
                    @foreach ($gedung as $g)
                        <option value="{{ $g->id_gedung }}" @selected(old('id_gedung') == $g->id_gedung)>
                            {{ $g->kode_gedung }} - {{ $g->nama_gedung }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="kode_ruangan" value="{{ old('kode_ruangan') }}" placeholder="Kode, mis. A-202" maxlength="20" required>

                <input type="text" name="nama_ruangan" value="{{ old('nama_ruangan') }}" placeholder="Nama, mis. Ruang Kuliah" maxlength="100" required>

                <input type="number" name="lantai" value="{{ old('lantai') }}" placeholder="Lantai" min="1" max="20" required>

                <button type="submit">Tambah Ruangan</button>
            </form>

            @if ($errors->any())
                <div class="field-error">
                    @foreach ($errors->all() as $pesan)
                        <div>{{ $pesan }}</div>
                    @endforeach
                </div>
            @endif
        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>KODE</th>
                        <th>NAMA RUANGAN</th>
                        <th>GEDUNG</th>
                        <th>LANTAI</th>
                        <th>BARANG</th>
                        <th>LAPORAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ruangan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td><strong>{{ $item->kode_ruangan }}</strong></td>

                            <td>{{ $item->nama_ruangan }}</td>

                            <td>{{ $item->gedung->nama_gedung }}</td>

                            <td>{{ $item->lantai }}</td>

                            <td>
                                <a href="{{ route('admin.barang.index', ['ruangan' => $item->id_ruangan]) }}">{{ $item->barang_count }}</a>
                            </td>

                            <td>{{ $item->laporan_count }}</td>

                            <td>
                                @if ($item->laporan_count > 0)
                                    <span class="status-badge status-unknown">Dipakai</span>
                                @else
                                    <form class="inline-form" method="POST" action="{{ route('admin.ruangan.destroy', $item->id_ruangan) }}"
                                        onsubmit="return confirm(@js("Hapus ruangan {$item->kode_ruangan} beserta {$item->barang_count} barangnya?"))">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Belum ada ruangan.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection
