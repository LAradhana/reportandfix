{{--
    Layout halaman Login dan Daftar: panel biru di kiri (layar lebar saja), formulir di kanan.
    Bagian yang diisi tiap halaman:
      @section('title')  judul tab browser
      @section('content') formulir
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - {{ config('app.name') }}</title>

    {{ \Illuminate\Support\Facades\Vite::fonts() }}

    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

    <div class="flex min-h-screen">

        {{-- Kiri: nama aplikasi dan penjelasan singkat (disembunyikan di ponsel) --}}
        <div class="hidden w-1/2 flex-col justify-between bg-navy-900 p-12 text-white lg:flex xl:p-16">
            <span class="text-xl font-bold tracking-tight">HELPDESK <span class="text-aksen">FASILITAS KAMPUS</span></span>

            <div class="max-w-lg">
                <p class="text-xs font-semibold tracking-wider text-aksen uppercase">Universitas Sam Ratulangi</p>
                <h1 class="mt-4 text-4xl leading-tight font-bold">Sistem Pelaporan dan Pemantauan Kerusakan Fasilitas</h1>
                <p class="mt-4 text-sm leading-relaxed text-navy-100">
                    Layanan bagi sivitas akademika Universitas Sam Ratulangi untuk melaporkan kerusakan sarana dan prasarana kampus
                    serta memantau proses penanganannya hingga selesai.
                </p>
            </div>

            <p class="text-xs text-navy-200">&copy; 2026 Universitas Sam Ratulangi</p>
        </div>

        {{-- Kanan: formulir --}}
        <div class="flex w-full items-center justify-center px-5 py-10 lg:w-1/2">
            <div class="w-full max-w-md">

                {{-- Nama aplikasi di ponsel (panel kiri tidak tampil) --}}
                <div class="mb-8 lg:hidden">
                    <span class="block text-lg font-bold tracking-tight text-navy-900">HELPDESK <span class="text-aksen">FASILITAS KAMPUS</span></span>
                    <span class="block text-xs text-slate-500">Universitas Sam Ratulangi</span>
                </div>

                {{-- Pesan dari server, mis. sesi berakhir --}}
                @if (session('error'))
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Ditampilkan skrip di bawah bila halaman sebelumnya dimuat ulang karena sesi habis --}}
                <div id="pesan-sesi-habis" class="mb-6 hidden rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                    Sesi Anda berakhir karena tidak ada aktivitas selama {{ config('session.lifetime') }} menit. Silakan masuk kembali.
                </div>

                @yield('content')
            </div>
        </div>

    </div>

    <script>
        // Datang dari halaman yang sesinya habis (lihat layouts/app): tampilkan alasannya sekali
        if (sessionStorage.getItem('sesiHabis')) {
            sessionStorage.removeItem('sesiHabis');
            document.getElementById('pesan-sesi-habis').classList.remove('hidden');
        }

        // Halaman lama dari memori browser (tombol Back) dimuat ulang supaya token formulirnya baru
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                location.reload();
            }
        });
    </script>

    @include('layouts.skrip-form')

</body>

</html>
