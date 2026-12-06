@extends('admin.layouts.app')

@section('title', 'Data Akun')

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

                <h1>Data Akun</h1>

                <p>
                    Akun baru selalu menjadi pelapor. Ubah peran di sini jika akun tersebut teknisi atau admin.
                </p>
            </div>

            <div class="page-badge">
                <span>👤</span>
                {{ $akun->count() }}
            </div>
        </div>


        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif

        @error('role')
            <div class="flash flash-error">{{ $message }}</div>
        @enderror


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA</th>
                        <th>EMAIL</th>
                        <th>PERAN</th>
                        <th>UBAH PERAN</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($akun as $index => $item)
                        @php
                            $warnaPeran = match ($item->role) {
                                'admin' => 'processing',
                                'teknisi' => 'waiting',
                                default => 'success',
                            };
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td><strong>{{ $item->nama_user }}</strong></td>

                            <td>{{ $item->email }}</td>

                            <td>
                                <span class="status-badge status-{{ $warnaPeran }}">
                                    {{ ucfirst($item->role) }}
                                </span>
                            </td>

                            <td>
                                @if ($item->id_user === auth()->id())
                                    Akun Anda
                                @elseif ($item->email === $adminUtama)
                                    Admin utama
                                @else
                                    <form class="inline-form" method="POST" action="{{ route('admin.akun.update-role', $item->id_user) }}">
                                        @csrf
                                        @method('PATCH')

                                        <select name="role">
                                            <option value="pelapor" @selected($item->role === 'pelapor')>Pelapor</option>
                                            <option value="teknisi" @selected($item->role === 'teknisi')>Teknisi</option>
                                            <option value="admin" @selected($item->role === 'admin')>Admin</option>
                                        </select>

                                        <button type="submit">Simpan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

@endsection
