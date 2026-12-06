@extends('layouts.app')

@section('title', 'Data Akun')
@section('deskripsi', 'Akun baru selalu menjadi pelapor. Ubah peran di sini jika akun tersebut teknisi atau admin.')

@section('content')

    @error('role')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ $message }}</div>
    @enderror

    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Daftar akun</h2>
                <p class="kartu-sub">{{ $akun->count() }} akun terdaftar</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Ubah peran</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($akun as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="font-medium text-slate-900">{{ $item->nama_user }}</td>

                            <td>{{ $item->email }}</td>

                            <td>
                                <span @class([
                                    'badge',
                                    'badge-ungu' => $item->role === 'admin',
                                    'badge-biru' => $item->role === 'teknisi',
                                    'badge-abu' => $item->role === 'pelapor',
                                ])>{{ ucfirst($item->role) }}</span>
                            </td>

                            <td>
                                @if ($item->id_user === auth()->id())
                                    <span class="text-slate-500">Akun Anda</span>
                                @elseif ($item->email === $adminUtama)
                                    <span class="text-slate-500">Admin utama</span>
                                @else
                                    <form class="flex items-center gap-2" method="POST" action="{{ route('admin.akun.update-role', $item->id_user) }}">
                                        @csrf
                                        @method('PATCH')

                                        <select name="role" class="isian w-auto py-1.5">
                                            <option value="pelapor" @selected($item->role === 'pelapor')>Pelapor</option>
                                            <option value="teknisi" @selected($item->role === 'teknisi')>Teknisi</option>
                                            <option value="admin" @selected($item->role === 'admin')>Admin</option>
                                        </select>

                                        <button type="submit" class="tombol tombol-garis tombol-kecil">Simpan</button>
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
