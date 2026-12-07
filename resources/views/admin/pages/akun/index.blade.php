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

                            <td class="font-medium text-slate-900">
                                {{ $item->nama_user }}

                                {{-- teknisi: tombol untuk membuka baris kinerja di bawahnya --}}
                                @if ($item->role === 'teknisi')
                                    <button type="button" class="tombol tombol-garis tombol-kecil ml-2"
                                        onclick="document.getElementById('kinerja-{{ $item->id_user }}').classList.toggle('hidden')">
                                        Kinerja
                                    </button>
                                @endif
                            </td>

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

                        {{-- Kinerja teknisi, tersembunyi sampai tombol "Kinerja" ditekan --}}
                        @if ($item->role === 'teknisi')
                            @php $k = $kinerja[$item->id_user]; @endphp
                            <tr id="kinerja-{{ $item->id_user }}" class="hidden bg-slate-50">
                                <td colspan="5">
                                    <p class="mb-3 text-xs text-slate-500">Kinerja {{ $item->nama_user }} · jam dihitung dari Mulai Perbaikan sampai Selesai</p>

                                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                                            <p class="text-xs text-slate-500">Selesai</p>
                                            <p class="mt-1 text-xl font-bold text-emerald-700">{{ $k['selesai'] }}</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                                            <p class="text-xs text-slate-500">Tidak selesai</p>
                                            <p class="mt-1 text-xl font-bold text-orange-700">{{ $k['tidak_selesai'] }}</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                                            <p class="text-xs text-slate-500">Total jam pengerjaan</p>
                                            <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($k['total_jam'], 1, ',', '.') }} jam</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                                            <p class="text-xs text-slate-500">Rata-rata per laporan</p>
                                            <p class="mt-1 text-xl font-bold text-slate-900">
                                                {{ $k['rata_jam'] !== null ? number_format($k['rata_jam'], 1, ',', '.') . ' jam' : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
