{{--
    Layout utama untuk ketiga peran (admin, teknisi, pelapor):
    header di atas, sidebar biru di kiri (di ponsel jadi menu yang bisa dibuka), isi halaman di kanan.

    Bagian yang diisi tiap halaman:
      @section('title')      judul halaman (juga dipakai di tab browser dan breadcrumb)
      @section('judul')      judul besar pengganti title, tanpa label area (opsional)
      @section('deskripsi')  kalimat penjelasan di bawah judul (opsional)
      @section('aksi')       tombol di kanan judul (opsional)
      @section('induk')      alamat halaman induk untuk tombol Back/Kembali (opsional, bawaannya Beranda)
      @section('content')    isi halaman
--}}
@php
    $user = auth()->user();

    $namaPeran = match ($user->role) {
        'admin' => 'Admin',
        'teknisi' => 'Teknisi',
        default => 'Pelapor',
    };

    $jumlahBelumDibaca = $user->unreadNotifications()->count();

    // Beranda tiap peran: induk bawaan semua halaman. Beranda sendiri tidak punya induk;
    // tombol Back di Beranda menampilkan dialog keluar.
    $ruteBeranda = match ($user->role) {
        'admin' => 'admin.dashboard',
        'teknisi' => 'teknisi.dashboard',
        default => 'pelapor.laporan-saya',
    };
    $beranda = request()->routeIs($ruteBeranda);
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - {{ config('app.name') }}</title>

    {{ \Illuminate\Support\Facades\Vite::fonts() }}

    @vite('resources/css/app.css')

    @stack('styles')
</head>

<body data-induk="@yield('induk', $beranda ? '' : route($ruteBeranda))" class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

    @include('layouts.header')

    @include('layouts.sidebar')

    {{-- Latar gelap di belakang menu saat dibuka di ponsel; diklik = tutup menu --}}
    <div id="latar-menu" data-menu class="fixed inset-0 top-16 z-20 hidden bg-slate-900/40 lg:hidden"></div>

    <main class="pt-16 lg:pl-64">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

            {{-- Judul halaman --}}
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    @hasSection('judul')
                        {{-- judul khusus halaman (mis. sapaan di dashboard), tanpa label area --}}
                        <h1 class="text-2xl font-bold text-slate-900">@yield('judul')</h1>
                    @else
                        <p class="text-xs font-semibold tracking-wider text-navy-700 uppercase">Area {{ $namaPeran }}</p>

                        <h1 class="mt-1 text-2xl font-bold text-slate-900">@yield('title')</h1>
                    @endif

                    @hasSection('deskripsi')
                        <p class="mt-1 text-sm text-slate-500">@yield('deskripsi')</p>
                    @endif
                </div>

                @hasSection('aksi')
                    <div class="flex flex-wrap gap-2">
                        @yield('aksi')
                    </div>
                @endif
            </div>

            {{-- Pesan berhasil / gagal dari controller --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>
    </main>

    {{-- Dialog saat tombol Back ditekan di Beranda --}}
    <dialog id="dialog-keluar" class="m-auto w-[calc(100%-2.5rem)] max-w-sm rounded-xl bg-white p-6 shadow-xl backdrop:bg-slate-900/40">
        <h2 class="text-lg font-bold text-slate-900">Keluar dari aplikasi?</h2>
        <p class="mt-2 text-sm text-slate-500">Anda akan keluar dari akun ini dan kembali ke halaman masuk.</p>

        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-tutup-dialog class="tombol tombol-garis">Batal</button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="tombol tombol-bahaya">Keluar</button>
            </form>
        </div>
    </dialog>

    <script>
        // Ponsel: tombol menu (dan latar gelap) membuka/menutup sidebar
        document.querySelectorAll('[data-menu]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                document.getElementById('sidebar').classList.toggle('-translate-x-full');
                document.getElementById('latar-menu').classList.toggle('hidden');
            });
        });

        // Menu akun di header tertutup saat klik di luar menu
        document.addEventListener('click', function (event) {
            document.querySelectorAll('details[data-dropdown]').forEach(function (menu) {
                if (! menu.contains(event.target)) {
                    menu.removeAttribute('open');
                }
            });
        });

        // ===== Sesi habis setelah SESSION_LIFETIME menit tanpa aktivitas =====
        // Server menghapus sesi bila tidak ada permintaan selama itu. Setiap sentuhan dihitung aktivitas
        // (ketuk, geser, ketik, isi formulir): paling sering sekali per menit browser memanggil /sesi,
        // dan sesi di server diperpanjang.
        // Halaman yang benar-benar dibiarkan dimuat ulang setelah sesinya habis, jadi langsung ke halaman masuk.
        const lamaSesi = {{ config('session.lifetime') }} * 60 * 1000;
        let pengingatSesi;
        let terakhirDiperpanjang = Date.now(); // membuka halaman ini juga memperpanjang sesi

        function mulaiHitungSesi() {
            clearTimeout(pengingatSesi);

            pengingatSesi = setTimeout(function () {
                sessionStorage.setItem('sesiHabis', '1'); // dibaca halaman masuk untuk menampilkan alasannya
                location.reload();
            }, lamaSesi + 5000);
        }

        function catatAktivitas() {
            if (Date.now() - terakhirDiperpanjang < 60 * 1000) {
                return;
            }

            terakhirDiperpanjang = Date.now();

            fetch('{{ route('sesi') }}')
                .then(function (respons) {
                    // diarahkan ke halaman masuk = sesi sudah habis lebih dulu, jadi hitungan tidak diulang
                    if (! respons.redirected) {
                        mulaiHitungSesi();
                    }
                })
                .catch(function () {}); // jaringan putus: biarkan hitungan berjalan
        }

        // ketuk/klik, tombol keyboard, isi formulir, dan geser (capture: geser di dalam menu samping juga terhitung)
        ['pointerdown', 'keydown', 'input'].forEach(function (jenis) {
            document.addEventListener(jenis, catatAktivitas);
        });
        document.addEventListener('scroll', catatAktivitas, { capture: true, passive: true });

        sessionStorage.removeItem('sesiHabis'); // halaman ini terbuka = masih login
        mulaiHitungSesi();

        // Halaman lama dari memori browser (tombol Back) dimuat ulang: isinya terbaru,
        // token formulirnya baru, dan setelah logout langsung diarahkan ke halaman masuk.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                location.reload();
            }
        });

        // ===== Tombol Back (ponsel/browser) dan tombol Kembali: naik ke halaman induk =====
        // Induk tiap halaman ada di <body data-induk>: detail → daftar → Beranda. Beranda tidak punya induk.
        const induk = document.body.dataset.induk;

        // "Penjaga" = satu langkah riwayat tambahan untuk halaman ini. Tombol Back hanya membuang penjaga
        // (halaman tidak berpindah), lalu skrip ini yang memilih tujuannya: induk, atau dialog keluar di Beranda.
        // Browser baru mengakui langkah tambahan setelah halaman disentuh, jadi penjaga dipasang pada sentuhan pertama.
        // Sebelum halaman disentuh, Back berjalan seperti biasa (ke halaman sebelumnya).
        let adaPenjaga = Boolean(history.state && history.state.penjaga);
        let tujuanBerikutnya = null;

        document.addEventListener('pointerup', function (event) {
            // menekan tautan atau tombol kirim akan pindah halaman, jadi tidak perlu penjaga
            if (adaPenjaga || event.target.closest('a[href], button[type=submit], form button:not([type])')) {
                return;
            }

            history.pushState({ penjaga: true }, '');
            adaPenjaga = true;
        });

        // Back ditekan: penjaga terbuang, kita kembali ke langkah halaman ini
        window.addEventListener('popstate', function (event) {
            // tombol Maju (forward) kembali ke penjaga
            if (event.state && event.state.penjaga) {
                adaPenjaga = true;
                return;
            }

            if (! adaPenjaga) {
                return;
            }

            adaPenjaga = false;

            if (tujuanBerikutnya) {
                location.replace(tujuanBerikutnya);
            } else if (induk) {
                keInduk();
            } else {
                document.getElementById('dialog-keluar').showModal();
            }
        });

        // Naik ke induk. Kalau halaman ini dibuka dari induknya, cukup mundur satu langkah (riwayat tetap rapi);
        // kalau tidak (mis. dibuka dari email), halaman ini diganti dengan induknya.
        function keInduk() {
            if (document.referrer === induk) {
                history.back();
            } else {
                location.replace(induk);
            }
        }

        // Pindah halaman. ganti = halaman ini diganti (tidak menambah langkah riwayat).
        function pindah(alamat, ganti) {
            if (ganti && adaPenjaga) {
                // buang penjaga dulu, lalu ganti halaman ini (dilanjutkan di popstate)
                tujuanBerikutnya = alamat;
                history.back();
            } else if (ganti || adaPenjaga) {
                // ganti halaman ini, atau ganti penjaga (hasilnya sama dengan menambah satu langkah)
                location.replace(alamat);
            } else {
                location.assign(alamat);
            }
        }

        document.addEventListener('click', function (event) {
            const tautan = event.target.closest('a[href]');

            // tab baru (Ctrl/Shift/target), unduhan, dan situs lain dibiarkan seperti biasa
            if (! tautan || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey
                || tautan.target || tautan.hasAttribute('download') || tautan.origin !== location.origin) {
                return;
            }

            event.preventDefault();

            // data-kembali: tombol Kembali, sama dengan tombol Back (penjaga dibuang dulu, dilanjutkan di popstate)
            if (tautan.hasAttribute('data-kembali')) {
                adaPenjaga ? history.back() : keInduk();
                return;
            }

            // data-ganti: menu sidebar, lonceng, dan logo mengganti halaman ini.
            // Dari Beranda tetap menambah langkah, supaya Beranda selalu ada di bawahnya.
            pindah(tautan.href, tautan.hasAttribute('data-ganti') && induk !== '');
        });

        // Dialog keluar: Batal menutup dialog
        document.querySelector('[data-tutup-dialog]').addEventListener('click', function () {
            document.getElementById('dialog-keluar').close();
        });
    </script>

    @include('layouts.skrip-form')

    @stack('scripts')

</body>

</html>
