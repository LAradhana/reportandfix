{{--
    Layout utama untuk ketiga peran (admin, teknisi, pelapor):
    header di atas, sidebar biru di kiri (di ponsel jadi menu yang bisa dibuka), isi halaman di kanan.

    Bagian yang diisi tiap halaman:
      @section('title')      judul halaman (juga dipakai di tab browser dan breadcrumb)
      @section('judul')      judul besar pengganti title, tanpa label area (opsional)
      @section('deskripsi')  kalimat penjelasan di bawah judul (opsional)
      @section('aksi')       tombol di kanan judul (opsional)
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
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Report &amp; Fix</title>

    {{ \Illuminate\Support\Facades\Vite::fonts() }}

    @vite('resources/css/app.css')

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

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
    </script>

    @stack('scripts')

</body>

</html>
