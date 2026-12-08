@extends('layouts.app')

@section('title', 'Buat Laporan')
@section('deskripsi', 'Laporkan fasilitas kampus yang rusak. Pilih ruangan, lalu barang yang rusak di ruangan itu.')

@section('content')

    <div class="kartu max-w-3xl">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Formulir laporan</h2>
                <p class="kartu-sub">Kolom bertanda <span class="text-red-600">*</span> wajib diisi.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('pelapor.form-laporan.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="kartu-isi space-y-5">

                {{-- 1. Ruangan --}}
                <div>
                    <label for="id_ruangan" class="label">Ruangan <span class="text-red-600">*</span></label>

                    <select id="id_ruangan" name="id_ruangan" class="isian" required>
                        <option value="">Pilih ruangan</option>

                        @foreach ($ruangan->groupBy(fn ($r) => $r->gedung->nama_gedung) as $namaGedung => $daftarRuangan)
                            <optgroup label="{{ $namaGedung }}">
                                @foreach ($daftarRuangan as $r)
                                    <option value="{{ $r->id_ruangan }}" @selected(old('id_ruangan') == $r->id_ruangan)>
                                        {{ $r->kode_ruangan }} - {{ $r->nama_ruangan }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>

                    @error('id_ruangan') <p class="galat">{{ $message }}</p> @enderror
                </div>


                {{-- 2. Barang di ruangan itu (diisi JavaScript), ada pilihan "Lainnya" --}}
                <div>
                    <label for="id_barang" class="label">Barang yang rusak <span class="text-red-600">*</span></label>

                    <select id="id_barang" name="id_barang" class="isian" required disabled>
                        <option value="">Pilih ruangan dulu</option>
                    </select>

                    <p id="infoKategori" class="bantuan">Pilih "Lainnya" bila barangnya tidak ada di daftar.</p>

                    @error('id_barang') <p class="galat">{{ $message }}</p> @enderror
                </div>


                {{-- 3. Kategori: hanya muncul bila barangnya "Lainnya" --}}
                <div id="grupKategori" hidden>
                    <label for="id_kategori" class="label">Kategori <span class="text-red-600">*</span></label>

                    <select id="id_kategori" name="id_kategori" class="isian" disabled>
                        <option value="">Pilih kategori</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}" @selected(old('id_kategori') == $item->id_kategori)>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_kategori') <p class="galat">{{ $message }}</p> @enderror
                </div>


                {{-- 4. Deskripsi --}}
                <div>
                    <label for="deskripsi" class="label">Deskripsi kerusakan <span class="text-red-600">*</span></label>

                    <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="1000" class="isian" required
                        placeholder="Contoh: AC tidak dingin dan meneteskan air sejak pagi.">{{ old('deskripsi') }}</textarea>

                    <div class="flex justify-between gap-3">
                        <p class="bantuan">Jelaskan kondisi kerusakan dan sejak kapan terjadi.</p>
                        <p id="counter" class="bantuan shrink-0">0/1000</p>
                    </div>

                    @error('deskripsi') <p class="galat">{{ $message }}</p> @enderror
                </div>


                {{-- 5. Foto kerusakan --}}
                <div>
                    <label for="foto" class="label">Foto kerusakan <span class="text-red-600">*</span></label>

                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" required
                        class="isian p-1.5 file:mr-3 file:rounded-md file:border-0 file:bg-navy-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-navy-800">

                    <p class="bantuan">JPG atau PNG, maksimal 5 MB.</p>

                    <div id="fotoPreview" class="mt-3 rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-sm text-slate-500">
                        <span>Belum ada foto dipilih</span>
                    </div>

                    @error('foto') <p class="galat">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="flex justify-end gap-2 border-t border-slate-200 px-5 py-4">
                <a href="{{ route('pelapor.laporan-saya') }}" class="tombol tombol-garis">Batal</a>

                <button type="submit" class="tombol tombol-utama">Kirim Laporan</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            // ===== Dropdown barang mengikuti ruangan =====
            const barangPerRuangan = @json($barangPerRuangan);
            const barangLama = @json(old('id_barang')); // pilihan sebelumnya bila form gagal divalidasi

            const pilihRuangan = document.getElementById('id_ruangan');
            const pilihBarang = document.getElementById('id_barang');
            const grupKategori = document.getElementById('grupKategori');
            const pilihKategori = document.getElementById('id_kategori');
            const infoKategori = document.getElementById('infoKategori');

            function isiBarang() {
                const daftar = barangPerRuangan[pilihRuangan.value] || [];

                pilihBarang.innerHTML = '';
                pilihBarang.add(new Option(pilihRuangan.value ? 'Pilih barang' : 'Pilih ruangan dulu', ''));

                daftar.forEach(function (barang) {
                    const opsi = new Option(barang.nama, barang.id);
                    opsi.dataset.kategori = barang.kategori;
                    pilihBarang.add(opsi);
                });

                if (pilihRuangan.value) {
                    pilihBarang.add(new Option('Lainnya (tidak ada di daftar)', 'lainnya'));
                }

                pilihBarang.disabled = !pilihRuangan.value;
                aturKategori();
            }

            // Kategori ikut barang; dropdown kategori hanya muncul untuk "Lainnya"
            function aturKategori() {
                const opsi = pilihBarang.selectedOptions[0];
                const lainnya = pilihBarang.value === 'lainnya';

                grupKategori.hidden = !lainnya;
                pilihKategori.disabled = !lainnya;
                pilihKategori.required = lainnya;

                if (opsi && opsi.dataset.kategori) {
                    infoKategori.textContent = 'Kategori: ' + opsi.dataset.kategori + ' (otomatis mengikuti barang)';
                } else if (lainnya) {
                    infoKategori.textContent = 'Barang tidak terdaftar: pilih kategorinya di bawah, lalu sebutkan barangnya di deskripsi.';
                } else {
                    infoKategori.textContent = 'Pilih "Lainnya" bila barangnya tidak ada di daftar.';
                }
            }

            pilihRuangan.addEventListener('change', isiBarang);
            pilihBarang.addEventListener('change', aturKategori);

            isiBarang();
            if (barangLama) {
                pilihBarang.value = barangLama;
                aturKategori();
            }


            // ===== Penghitung karakter deskripsi =====
            const deskripsi = document.getElementById('deskripsi');
            const counter = document.getElementById('counter');

            function hitungKarakter() {
                counter.textContent = deskripsi.value.length + '/1000';
            }

            deskripsi.addEventListener('input', hitungKarakter);
            hitungKarakter();


            // ===== Foto: dikecilkan (layouts/skrip-form), dicek, lalu ditampilkan =====
            const fotoInput = document.getElementById('foto');
            const fotoPreview = document.getElementById('fotoPreview');

            fotoInput.addEventListener('change', async function () {
                const file = await kecilkanFoto(this);

                if (!file) {
                    fotoPreview.innerHTML = '<span>Belum ada foto dipilih</span>';
                    return;
                }

                if (!['image/jpeg', 'image/png'].includes(file.type)) {
                    fotoPreview.innerHTML = '<span>Foto harus berformat JPG atau PNG.</span>';
                    this.value = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    fotoPreview.innerHTML = '<span>Ukuran foto lebih dari 5 MB.</span>';
                    this.value = '';
                    return;
                }

                const gambar = document.createElement('img');
                gambar.src = URL.createObjectURL(file);
                gambar.alt = 'Pratinjau foto kerusakan';
                gambar.className = 'mx-auto max-h-64 rounded-md';

                const nama = document.createElement('p');
                nama.textContent = file.name;
                nama.className = 'mt-2 truncate text-xs text-slate-500';

                fotoPreview.replaceChildren(gambar, nama);
            });
        </script>
    @endpush

@endsection
