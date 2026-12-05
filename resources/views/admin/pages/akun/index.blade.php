@extends('admin.layouts.app')

@section('title', 'Data Akun')

@section('content')

    @push('styles')
        {{-- Pakai gaya tabel yang sama dengan halaman Daftar Laporan --}}
        @vite('resources/css/admin/laporan.css')

        <style>
            .role-form { display: flex; gap: 8px; }
            .role-form select { min-width: 110px; height: 36px; padding: 0 10px; border: 1px solid #d5deea; border-radius: 7px; background: #fff; }
            .role-form button { height: 36px; padding: 0 14px; border: none; border-radius: 7px; background: var(--admin-navy); color: #fff; font-weight: 600; cursor: pointer; }
            .flash { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
            .flash-success { background: #ecfdf5; color: #047857; }
            .flash-error { background: #fff0f0; color: #c53030; }
        </style>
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
                                    <form class="role-form" method="POST" action="{{ route('admin.akun.update-role', $item->id_user) }}">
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
