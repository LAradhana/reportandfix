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

    <title>@yield('title') - Report &amp; Fix</title>

    {{ \Illuminate\Support\Facades\Vite::fonts() }}

    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

    <div class="flex min-h-screen">

        {{-- Kiri: nama aplikasi dan penjelasan singkat (disembunyikan di ponsel) --}}
        <div class="hidden w-1/2 flex-col justify-between bg-navy-900 p-12 text-white lg:flex xl:p-16">
            <div class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-lg bg-white/10 text-aksen">⚡</span>
                <span class="text-xl font-bold tracking-tight">REPORT<span class="text-aksen">&amp;FIX</span></span>
            </div>

            <div class="max-w-lg">
                <p class="text-xs font-semibold tracking-wider text-aksen uppercase">Helpdesk Fasilitas Kampus</p>
                <h1 class="mt-4 text-4xl leading-tight font-bold">Laporkan Kerusakan Fasilitas Kampus</h1>
                <p class="mt-4 text-sm leading-relaxed text-navy-100">
                    AC mati, proyektor rusak, atau kursi patah? Laporkan di sini, lalu pantau perbaikannya sampai selesai.
                </p>
            </div>

            <p class="text-xs text-navy-200">Rekayasa Perangkat Lunak · Universitas Sam Ratulangi</p>
        </div>

        {{-- Kanan: formulir --}}
        <div class="flex w-full items-center justify-center px-5 py-10 lg:w-1/2">
            <div class="w-full max-w-md">

                {{-- Nama aplikasi di ponsel (panel kiri tidak tampil) --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid size-10 place-items-center rounded-lg bg-navy-900 text-aksen">⚡</span>
                    <span>
                        <span class="block text-lg font-bold tracking-tight text-navy-900">REPORT<span class="text-aksen">&amp;FIX</span></span>
                        <span class="block text-xs text-slate-500">Helpdesk Fasilitas Kampus</span>
                    </span>
                </div>

                @yield('content')
            </div>
        </div>

    </div>

</body>

</html>
