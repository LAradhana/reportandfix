@extends('pelapor.layouts.app')

@section('title', 'Buat Laporan Baru')

@push('styles')
    @vite('resources/css/pelapor/form-laporan.css')
@endpush

@section('content')

    <div class="form-container">

        <a href="{{ route('pelapor.laporan-saya') }}" class="back-link">
            ← Kembali ke Laporan Saya
        </a>

        <section class="page-header">

            <h1>
                Buat Laporan Baru
            </h1>

            <p>
                Laporkan fasilitas kampus yang rusak. Pilih ruangan, lalu barang yang rusak di ruangan itu.
            </p>

        </section>


        <section class="form-card">

            <div class="form-header">

                <div class="form-icon">
                    ▣
                </div>

                <div>

                    <h2>
                        Formulir Laporan
                    </h2>

                    <p>
                        Kolom bertanda <span>*</span> wajib diisi
                    </p>

                </div>

            </div>


            <form method="POST" action="{{ route('pelapor.form-laporan.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- 1. Ruangan --}}
                <div class="form-group">

                    <label for="id_ruangan">
                        Ruangan <span>*</span>
                    </label>

                    <select id="id_ruangan" name="id_ruangan" required>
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

                    @error('id_ruangan')
                        <small class="form-error">{{ $message }}</small>
                    @enderror

                </div>


                {{-- 2. Barang di ruangan itu (diisi JavaScript), ada pilihan "Lainnya" --}}
                <div class="form-group">

                    <label for="id_barang">
                        Barang yang rusak <span>*</span>
                    </label>

                    <select id="id_barang" name="id_barang" required disabled>
                        <option value="">Pilih ruangan dulu</option>
                    </select>

                    <small id="infoKategori">
                        Pilih "Lainnya" bila barangnya tidak ada di daftar.
                    </small>

                    @error('id_barang')
                        <small class="form-error">{{ $message }}</small>
                    @enderror

                </div>


                {{-- 3. Kategori: hanya muncul bila barangnya "Lainnya" --}}
                <div class="form-group" id="grupKategori" hidden>

                    <label for="id_kategori">
                        Kategori <span>*</span>
                    </label>

                    <select id="id_kategori" name="id_kategori" disabled>
                        <option value="">Pilih kategori</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}" @selected(old('id_kategori') == $item->id_kategori)>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_kategori')
                        <small class="form-error">{{ $message }}</small>
                    @enderror

                </div>


                {{-- 4. Deskripsi --}}
                <div class="form-group">

                    <label for="deskripsi">
                        Deskripsi Kerusakan <span>*</span>
                    </label>

                    <textarea id="deskripsi" name="deskripsi" maxlength="1000" required
                        placeholder="Contoh: AC tidak dingin dan meneteskan air sejak pagi.">{{ old('deskripsi') }}</textarea>

                    <div class="description-footer">

                        <small>
                            Jelaskan kondisi kerusakan dan sejak kapan terjadi.
                        </small>

                        <span id="counter">
                            0/1000
                        </span>

                    </div>

                    @error('deskripsi')
                        <small class="form-error">{{ $message }}</small>
                    @enderror

                </div>


                {{-- 5. Foto kerusakan --}}
                <div class="form-group">

                    <label for="foto">
                        Foto Kerusakan <span>*</span>
                    </label>

                    <small class="form-help">
                        JPG atau PNG, maksimal 5 MB.
                    </small>

                    <div class="photo-upload">

                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" required>

                        <div id="fotoPreview" class="foto-preview">
                            <span>Belum ada foto dipilih</span>
                        </div>

                    </div>

                    @error('foto')
                        <small class="form-error">{{ $message }}</small>
                    @enderror

                </div>


                <div class="form-actions">

                    <a href="{{ route('pelapor.laporan-saya') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-submit">
                        ➤ &nbsp; Kirim Laporan
                    </button>

                </div>

            </form>

        </section>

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


            // ===== Pratinjau foto + cek ukuran =====
            const fotoInput = document.getElementById('foto');
            const fotoPreview = document.getElementById('fotoPreview');

            fotoInput.addEventListener('change', function () {
                const file = this.files[0];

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

                const nama = document.createElement('p');
                nama.textContent = file.name;

                fotoPreview.replaceChildren(gambar, nama);
            });
        </script>
    @endpush

@endsection
