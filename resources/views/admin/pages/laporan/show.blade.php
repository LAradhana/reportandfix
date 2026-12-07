@extends('layouts.app')

@section('title', 'Laporan ' . $laporan->nomor_tiket)
@section('deskripsi', 'Detail laporan, foto, dan riwayat status.')

{{-- induk untuk tombol Back/Kembali: laporan yang belum diteruskan → Laporan Masuk, lainnya → Semua Laporan --}}
@section('induk', route($laporan->id_status == 1 ? 'admin.laporan.masuk' : 'admin.laporan.index'))

@section('aksi')
    <a href="@yield('induk')" data-kembali class="tombol tombol-garis">
        <x-ikon nama="arrow-left" class="size-4" />
        Kembali
    </a>
@endsection

@section('content')

    <div class="grid items-start gap-6 lg:grid-cols-3">

        {{-- Kiri: data laporan, deskripsi, foto --}}
        <div class="space-y-6 lg:col-span-2">

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Informasi laporan</h2>
                    <x-status :id="$laporan->id_status" :nama="$laporan->statusLaporan->nama_status" />
                </div>

                <dl class="kartu-isi grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Nomor tiket</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $laporan->nomor_tiket }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Masuk</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->created_at->translatedFormat('l, j F Y, H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Barang</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->barang->nama_lengkap ?? 'Lainnya (tidak terdaftar)' }}
                            @if ($laporan->barang?->trashed())
                                <span class="badge badge-abu ml-1">Ditandai dihapus</span>
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Kategori</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->kategori->nama_kategori }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Ruangan</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->ruangan->kode_ruangan }} - {{ $laporan->ruangan->nama_ruangan }}
                            <span class="block text-xs font-normal text-slate-500">{{ $laporan->ruangan->gedung->nama_gedung }}, lantai {{ $laporan->ruangan->lantai }}</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $laporan->user->nama_user }}
                            <span class="block text-xs font-normal text-slate-500">{{ $laporan->user->email }}</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Prioritas</dt>
                        <dd class="mt-0.5"><x-prioritas :nilai="$laporan->prioritas" /></dd>
                    </div>

                    <div>
                        <dt class="text-slate-500">Teknisi</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->teknisi->nama_user ?? 'Belum ditugaskan' }}</dd>
                    </div>
                </dl>

                @if ($laporan->alasan_penolakan)
                    <div class="mx-5 mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Alasan penolakan</p>
                        <p class="mt-1">{{ $laporan->alasan_penolakan }}</p>
                    </div>
                @endif
            </div>

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Deskripsi kerusakan</h2>
                </div>

                <p class="kartu-isi text-sm whitespace-pre-line text-slate-700">{{ $laporan->deskripsi }}</p>
            </div>

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Foto</h2>
                </div>

                @if ($laporan->foto->isEmpty())
                    <x-kosong judul="Tidak ada foto" />
                @else
                    <div class="kartu-isi grid gap-4 sm:grid-cols-2">
                        @foreach ($laporan->foto as $foto)
                            <figure>
                                <a href="{{ asset('storage/' . $foto->path_file) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $foto->path_file) }}" alt="Foto {{ $foto->jenis }}" class="aspect-4/3 w-full rounded-lg border border-slate-200 object-cover">
                                </a>

                                <figcaption class="mt-2 text-xs text-slate-500">
                                    Foto {{ $foto->jenis }} · {{ $foto->created_at->translatedFormat('j M Y, H:i') }}
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>


        {{-- Kanan: pemeriksaan manual dan riwayat status --}}
        <div class="space-y-6">

            @if ($laporan->id_status == 6)
                {{-- Tindak lanjut laporan Tidak Selesai (BR-05): tandai barang dihapus bila memungkinkan --}}
                <div class="kartu">
                    <div class="kartu-kepala">
                        <div>
                            <h2 class="kartu-judul">Tindak lanjut Tidak Selesai</h2>
                            <p class="kartu-sub">Barang yang tidak bisa diperbaiki dapat ditandai dihapus.</p>
                        </div>
                    </div>

                    <div class="kartu-isi space-y-4 text-sm">
                        <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 text-orange-800">
                            <p class="font-semibold">Alasan tidak selesai ({{ $laporan->teknisi->nama_user ?? 'teknisi' }})</p>
                            <p class="mt-1 whitespace-pre-line">{{ $alasanTidakSelesai }}</p>
                        </div>

                        @if (! $laporan->barang)
                            <p class="text-slate-600">Barang "Lainnya" tidak terdaftar, jadi tidak ada barang yang perlu ditandai dihapus.</p>
                        @elseif ($laporan->barang->trashed())
                            <p class="text-slate-600">{{ $laporan->barang->nama_lengkap }} sudah ditandai dihapus.</p>
                        @elseif ($laporanLainAktif->isNotEmpty())
                            {{-- sama dengan aturan di Data Barang: barang dengan laporan aktif tidak bisa dihapus --}}
                            <p class="text-slate-600">
                                {{ $laporan->barang->nama_lengkap }} masih punya {{ $laporanLainAktif->count() }} laporan aktif
                                ({{ $laporanLainAktif->pluck('nomor_tiket')->join(', ') }}), jadi belum bisa ditandai dihapus.
                            </p>
                        @else
                            {{-- memakai route Data Barang yang sudah ada; sesudahnya kembali ke halaman ini --}}
                            <form method="POST" action="{{ route('admin.barang.destroy', $laporan->barang->id_barang) }}"
                                onsubmit="return confirm(@js("Tandai {$laporan->barang->nama_lengkap} di {$laporan->ruangan->kode_ruangan} sebagai dihapus? Barang tidak muncul lagi di daftar dan dropdown."))">
                                @csrf
                                @method('DELETE')

                                <p class="mb-3 text-slate-600">
                                    {{ $laporan->barang->nama_lengkap }} tidak muncul lagi di daftar barang dan dropdown lapor.
                                    Laporan lama tetap menampilkan namanya.
                                </p>
                                <button type="submit" class="tombol tombol-bahaya w-full">Tandai barang dihapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            @if ($laporan->id_status == 1)
                {{-- Laporan belum diteruskan: admin memeriksa dulu sebelum menolak/menugaskan --}}
                <form method="POST" action="{{ route('admin.laporan.periksa', $laporan->id_laporan) }}" class="kartu">
                    @csrf
                    @method('PATCH')

                    <div class="kartu-kepala">
                        <div>
                            <h2 class="kartu-judul">Pemeriksaan manual</h2>
                            <p class="kartu-sub">
                                {{ $laporan->hasil_pemeriksaan ? 'Sudah diperiksa. Simpan lagi bila ingin mengubah.' : 'Periksa kelengkapan dan kebenaran laporan.' }}
                            </p>
                        </div>
                    </div>

                    <div class="kartu-isi space-y-5">

                        {{-- Daftar periksa: hal-hal yang dicek admin --}}
                        <div>
                            <p class="label">Daftar periksa</p>

                            <ol class="list-inside list-decimal space-y-1 text-sm text-slate-700">
                                <li>Foto memperlihatkan kerusakan dengan jelas.</li>
                                <li>Deskripsi menjelaskan kerusakan dan sesuai dengan foto.</li>
                                <li>Ruangan dan barang yang dipilih sesuai.</li>
                                <li>Bukan laporan ganda untuk kerusakan yang sama.</li>
                            </ol>

                            @if ($laporanLainAktif->isNotEmpty())
                                <p class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                                    Barang ini masih punya laporan aktif lain:
                                    @foreach ($laporanLainAktif as $lain)
                                        <a href="{{ route('admin.laporan.show', $lain->id_laporan) }}" class="font-semibold underline">{{ $lain->nomor_tiket }}</a>{{ $loop->last ? '.' : ',' }}
                                    @endforeach
                                </p>
                            @elseif ($laporan->id_barang)
                                <p class="bantuan">Tidak ada laporan aktif lain untuk barang ini.</p>
                            @endif
                        </div>

                        <fieldset>
                            <legend class="label">Kelengkapan data</legend>

                            <div class="flex flex-wrap gap-2">
                                @foreach (['lengkap' => 'Lengkap', 'tidak_lengkap' => 'Tidak lengkap'] as $nilai => $teks)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm has-checked:border-navy-600 has-checked:bg-navy-50">
                                        <input type="radio" name="kelengkapan_data" value="{{ $nilai }}" class="accent-navy-800"
                                            @checked(old('kelengkapan_data', $laporan->kelengkapan_data) === $nilai)>
                                        {{ $teks }}
                                    </label>
                                @endforeach
                            </div>

                            @error('kelengkapan_data') <p class="galat">{{ $message }}</p> @enderror
                        </fieldset>

                        <fieldset>
                            <legend class="label">Hasil pemeriksaan</legend>

                            <div class="flex flex-wrap gap-2">
                                @foreach (['layak' => 'Layak diteruskan', 'tidak_layak' => 'Tidak layak'] as $nilai => $teks)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm has-checked:border-navy-600 has-checked:bg-navy-50">
                                        <input type="radio" name="hasil_pemeriksaan" value="{{ $nilai }}" class="accent-navy-800"
                                            @checked(old('hasil_pemeriksaan', $laporan->hasil_pemeriksaan) === $nilai)>
                                        {{ $teks }}
                                    </label>
                                @endforeach
                            </div>

                            @error('hasil_pemeriksaan') <p class="galat">{{ $message }}</p> @enderror
                        </fieldset>

                        <div>
                            <label for="catatan_pemeriksaan" class="label">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="catatan_pemeriksaan" name="catatan_pemeriksaan" rows="3" maxlength="500" class="isian"
                                placeholder="Mis. foto kurang jelas, mohon kirim laporan baru dengan foto yang lebih dekat.">{{ old('catatan_pemeriksaan', $laporan->catatan_pemeriksaan) }}</textarea>
                            @error('catatan_pemeriksaan') <p class="galat">{{ $message }}</p> @enderror
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="tampilkan_catatan" value="1" class="size-4 accent-navy-800"
                                @checked(old('tampilkan_catatan', $laporan->tampilkan_catatan))>
                            Tampilkan catatan ke pelapor
                        </label>

                        <button type="submit" class="tombol tombol-utama w-full">Simpan pemeriksaan</button>
                    </div>
                </form>

                {{-- Tindak lanjut baru muncul setelah pemeriksaan disimpan --}}
                @if ($laporan->hasil_pemeriksaan)
                    <div class="kartu">
                        <div class="kartu-kepala">
                            <div>
                                <h2 class="kartu-judul">Tindak lanjut</h2>
                                <p class="kartu-sub">Tugaskan ke teknisi, atau tolak dengan alasan.</p>
                            </div>
                        </div>

                        <div class="kartu-isi space-y-6">

                            {{-- Tugaskan: hanya bila hasil pemeriksaan layak --}}
                            @if ($laporan->hasil_pemeriksaan === 'layak')
                                <form method="POST" action="{{ route('admin.laporan.tugaskan', $laporan->id_laporan) }}" class="space-y-4">
                                    @csrf
                                    @method('PATCH')

                                    <fieldset>
                                        <legend class="label">Prioritas</legend>

                                        <div class="flex flex-wrap gap-2">
                                            @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $nilai => $teks)
                                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm has-checked:border-navy-600 has-checked:bg-navy-50">
                                                    <input type="radio" name="prioritas" value="{{ $nilai }}" class="accent-navy-800"
                                                        @checked(old('prioritas') === $nilai)>
                                                    {{ $teks }}
                                                </label>
                                            @endforeach
                                        </div>

                                        @error('prioritas') <p class="galat">{{ $message }}</p> @enderror
                                    </fieldset>

                                    <div>
                                        <label for="id_teknisi" class="label">Teknisi</label>
                                        <select id="id_teknisi" name="id_teknisi" class="isian">
                                            <option value="">Pilih teknisi</option>
                                            @foreach ($teknisi as $orang)
                                                {{-- teknisi yang slotnya penuh tidak bisa dipilih --}}
                                                <option value="{{ $orang->id_user }}"
                                                    @selected(old('id_teknisi') == $orang->id_user)
                                                    @disabled($orang->tugas_aktif_count >= $maksTugas)>
                                                    {{ $orang->nama_user }} ({{ $orang->tugas_aktif_count }}/{{ $maksTugas }} tugas aktif){{ $orang->tugas_aktif_count >= $maksTugas ? ' · penuh' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_teknisi') <p class="galat">{{ $message }}</p> @enderror

                                        @if ($teknisi->isEmpty())
                                            <p class="bantuan">Belum ada akun teknisi. Ubah peran akun di Data Akun.</p>
                                        @endif
                                    </div>

                                    <button type="submit" class="tombol tombol-utama w-full">Tugaskan</button>
                                </form>
                            @else
                                <p class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">
                                    Hasil pemeriksaan "Tidak layak", jadi laporan ini tidak bisa ditugaskan. Ubah hasil pemeriksaan bila keliru.
                                </p>
                            @endif

                            {{-- Tolak: alasan wajib dan dibaca pelapor --}}
                            <form method="POST" action="{{ route('admin.laporan.tolak', $laporan->id_laporan) }}"
                                class="space-y-3 border-t border-slate-200 pt-5"
                                onsubmit="return confirm('Tolak laporan {{ $laporan->nomor_tiket }}?')">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="alasan_penolakan" class="label">Alasan penolakan</label>
                                    <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" maxlength="500" class="isian"
                                        placeholder="Mis. foto tidak memperlihatkan kerusakan.">{{ old('alasan_penolakan') }}</textarea>
                                    <p class="bantuan">Alasan ini dapat dibaca pelapor.</p>
                                    @error('alasan_penolakan') <p class="galat">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" class="tombol tombol-bahaya w-full">Tolak laporan</button>
                            </form>
                        </div>
                    </div>
                @endif

            @elseif ($laporan->hasil_pemeriksaan)
                {{-- Laporan sudah diteruskan: hasil pemeriksaan hanya ditampilkan --}}
                <div class="kartu">
                    <div class="kartu-kepala">
                        <h2 class="kartu-judul">Hasil pemeriksaan</h2>
                    </div>

                    <dl class="kartu-isi space-y-3 text-sm">
                        <div>
                            <dt class="text-slate-500">Kelengkapan data</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->kelengkapan_data === 'lengkap' ? 'Lengkap' : 'Tidak lengkap' }}</dd>
                        </div>

                        <div>
                            <dt class="text-slate-500">Hasil</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $laporan->hasil_pemeriksaan === 'layak' ? 'Layak diteruskan' : 'Tidak layak' }}</dd>
                        </div>

                        @if ($laporan->catatan_pemeriksaan)
                            <div>
                                <dt class="text-slate-500">Catatan ({{ $laporan->tampilkan_catatan ? 'ditampilkan ke pelapor' : 'hanya untuk admin' }})</dt>
                                <dd class="mt-0.5 whitespace-pre-line text-slate-700">{{ $laporan->catatan_pemeriksaan }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <div class="kartu">
                <div class="kartu-kepala">
                    <h2 class="kartu-judul">Riwayat status</h2>
                </div>

                <ol class="kartu-isi space-y-5">
                    @foreach ($laporan->history as $riwayat)
                        <li class="relative border-l-2 border-slate-200 pl-4">
                            <span class="absolute top-1 -left-[5px] size-2 rounded-full bg-navy-600"></span>

                            <x-status :id="$riwayat->id_status" :nama="$riwayat->statusLaporan->nama_status" />

                            @if ($riwayat->catatan)
                                <p class="mt-1.5 text-sm text-slate-700">{{ $riwayat->catatan }}</p>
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

    </div>

@endsection
