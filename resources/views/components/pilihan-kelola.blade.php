{{--
    Dropdown pilihan yang isinya bisa ditambah (+) dan dihapus (−) langsung, tanpa pindah halaman.
    Dipakai untuk gedung (Data Ruangan) dan kategori (Data Barang).

    Contoh:
    <x-pilihan-kelola name="id_gedung" label="Gedung" :pilihan="[1 => 'Gedung A']"
        :url-tambah="route('admin.gedung.store')" :url-hapus="route('admin.gedung.destroy', '__ID__')" />

    Cara kerja:
    - Nilai yang dipilih disimpan di input tersembunyi bernama "name", jadi ikut terkirim bersama form.
    - Tombol + mengirim nama baru ke url-tambah (fetch POST); pilihan baru langsung muncul dan terpilih.
    - Tombol − mengirim ke url-hapus (fetch DELETE, __ID__ diganti id pilihan). Kalau server menolak,
      alasannya tampil di bawah kolom nama baru.
--}}
@props([
    'name',
    'label',
    'pilihan',                    // [id => nama]
    'terpilih' => null,
    'urlTambah',
    'urlHapus',
    'kosong' => 'Pilih',          // teks saat belum ada yang dipilih
    'placeholderBaru' => 'Nama baru',
    'tetap' => [],                // id yang tidak bisa dihapus (tanpa tombol −)
])

@php
    $namaTerpilih = $pilihan[$terpilih] ?? null;
@endphp

<div {{ $attributes }} data-pilihan-kelola data-url-tambah="{{ $urlTambah }}" data-url-hapus="{{ $urlHapus }}">
    <span class="label">{{ $label }}</span>

    <input type="hidden" name="{{ $name }}" value="{{ $namaTerpilih ? $terpilih : '' }}" data-nilai>

    <details data-dropdown class="relative">
        <summary class="isian flex cursor-pointer list-none items-center justify-between gap-2 [&::-webkit-details-marker]:hidden">
            <span data-teks data-kosong="{{ $kosong }}" @class(['truncate', 'text-slate-400' => ! $namaTerpilih])>{{ $namaTerpilih ?? $kosong }}</span>
            <x-ikon nama="chevron-down" class="size-4 shrink-0 text-slate-400" />
        </summary>

        <div class="absolute left-0 z-30 mt-1 w-full min-w-64 rounded-lg border border-slate-200 bg-white shadow-lg">

            {{-- Paling atas: tulis nama baru lalu tekan + (atau Enter) --}}
            <div class="flex gap-2 border-b border-slate-100 p-2">
                <input type="text" data-baru maxlength="100" placeholder="{{ $placeholderBaru }}" class="isian py-1.5">

                <button type="button" data-tambah class="tombol tombol-utama px-2.5 py-1.5" title="Tambah" aria-label="Tambah">
                    <x-ikon nama="plus" class="size-4" />
                </button>
            </div>

            <p data-galat class="galat hidden px-3"></p>

            {{-- Daftar pilihan: klik nama = pilih, klik − = hapus --}}
            <ul data-daftar class="max-h-60 overflow-y-auto py-1">
                @foreach ($pilihan as $id => $nama)
                    <li data-id="{{ $id }}" class="flex items-center gap-1 px-1">
                        <button type="button" data-pilih @class([
                            'flex-1 truncate rounded-md px-2 py-1.5 text-left text-sm hover:bg-slate-50',
                            'bg-navy-50 font-semibold text-navy-800' => $namaTerpilih && $id == $terpilih,
                        ])>{{ $nama }}</button>

                        @unless (in_array($id, $tetap))
                            <button type="button" data-hapus class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus">
                                <x-ikon nama="minus" class="size-4" />
                            </button>
                        @endunless
                    </li>
                @endforeach
            </ul>
        </div>
    </details>

    {{-- Bentuk satu baris pilihan, disalin JavaScript saat menambah pilihan baru --}}
    <template data-contoh>
        <li class="flex items-center gap-1 px-1">
            <button type="button" data-pilih class="flex-1 truncate rounded-md px-2 py-1.5 text-left text-sm hover:bg-slate-50"></button>

            <button type="button" data-hapus class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus">
                <x-ikon nama="minus" class="size-4" />
            </button>
        </li>
    </template>

    @error($name) <p class="galat">{{ $message }}</p> @enderror
</div>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-pilihan-kelola]').forEach(function (kotak) {
                const nilai = kotak.querySelector('[data-nilai]');
                const teks = kotak.querySelector('[data-teks]');
                const dropdown = kotak.querySelector('details');
                const isianBaru = kotak.querySelector('[data-baru]');
                const galat = kotak.querySelector('[data-galat]');
                const daftar = kotak.querySelector('[data-daftar]');
                const contoh = kotak.querySelector('[data-contoh]');
                const kelasTerpilih = ['bg-navy-50', 'font-semibold', 'text-navy-800'];

                function tampilkanGalat(pesan) {
                    galat.textContent = pesan;
                    galat.classList.toggle('hidden', ! pesan);
                }

                // item = <li> yang dipilih, atau null untuk mengosongkan pilihan
                function pilih(item) {
                    nilai.value = item ? item.dataset.id : '';
                    teks.textContent = item ? item.querySelector('[data-pilih]').textContent : teks.dataset.kosong;
                    teks.classList.toggle('text-slate-400', ! item);

                    daftar.querySelectorAll('[data-pilih]').forEach(function (tombol) {
                        tombol.classList.remove(...kelasTerpilih);
                    });

                    if (item) {
                        item.querySelector('[data-pilih]').classList.add(...kelasTerpilih);
                    }
                }

                // Kirim ke server; kalau ditolak, lempar pesan alasannya
                async function kirim(url, method, isi) {
                    const respons = await fetch(url, {
                        method: method,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': @js(csrf_token()),
                        },
                        body: isi ? JSON.stringify(isi) : null,
                    });

                    const data = await respons.json().catch(function () { return {}; });

                    if (! respons.ok) {
                        // 422 dari validate(): ambil pesan galat pertama
                        const pesan = data.errors ? Object.values(data.errors)[0][0] : data.message;
                        throw new Error(pesan || 'Terjadi kesalahan, coba lagi.');
                    }

                    return data;
                }

                async function tambah() {
                    try {
                        const data = await kirim(kotak.dataset.urlTambah, 'POST', { nama: isianBaru.value });

                        const item = contoh.content.firstElementChild.cloneNode(true);
                        item.dataset.id = data.id;
                        item.querySelector('[data-pilih]').textContent = data.nama;
                        daftar.append(item);

                        isianBaru.value = '';
                        tampilkanGalat('');
                        pilih(item);
                        dropdown.open = false;
                    } catch (galatKirim) {
                        tampilkanGalat(galatKirim.message);
                    }
                }

                async function hapus(item) {
                    const nama = item.querySelector('[data-pilih]').textContent;

                    if (! confirm('Hapus "' + nama + '"?')) {
                        return;
                    }

                    try {
                        await kirim(kotak.dataset.urlHapus.replace('__ID__', item.dataset.id), 'DELETE');

                        if (nilai.value === item.dataset.id) {
                            pilih(null);
                        }

                        item.remove();
                        tampilkanGalat('');
                    } catch (galatKirim) {
                        tampilkanGalat(galatKirim.message);
                    }
                }

                daftar.addEventListener('click', function (event) {
                    const item = event.target.closest('li');

                    if (event.target.closest('[data-pilih]')) {
                        pilih(item);
                        dropdown.open = false;
                    } else if (event.target.closest('[data-hapus]')) {
                        hapus(item);
                    }
                });

                kotak.querySelector('[data-tambah]').addEventListener('click', tambah);

                // Enter di kolom nama baru = tambah (bukan mengirim form ruangan/barang)
                isianBaru.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        tambah();
                    }
                });
            });
        </script>
    @endpush
@endonce
