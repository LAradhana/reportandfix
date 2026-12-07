{{-- Header: logo, breadcrumb, lonceng notifikasi, menu akun ($user, $namaPeran, $ruteBeranda, $jumlahBelumDibaca dari layout) --}}
<header class="fixed inset-x-0 top-0 z-40 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 lg:px-6">

    <div class="flex min-w-0 items-center gap-3">

        {{-- Tombol menu, hanya di layar kecil --}}
        <button type="button" data-menu class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
            <x-ikon nama="menu" class="size-5" />
        </button>

        <a href="{{ route($ruteBeranda) }}" data-ganti class="flex min-w-0 items-center">
            <span class="min-w-0">
                <span class="block text-sm leading-tight font-bold tracking-tight text-navy-900 sm:text-base">HELPDESK <span class="block text-aksen sm:inline">FASILITAS KAMPUS</span></span>
                <span class="hidden truncate text-xs text-slate-500 sm:block">Universitas Sam Ratulangi</span>
            </span>
        </a>
    </div>


    <div class="flex items-center gap-2 sm:gap-4">

        {{-- Breadcrumb --}}
        <nav class="hidden text-sm text-slate-500 md:block" aria-label="Breadcrumb">
            <a href="{{ route($ruteBeranda) }}" data-ganti class="hover:text-navy-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="text-slate-700">@yield('title')</span>
        </nav>

        {{-- Lonceng notifikasi + jumlah belum dibaca --}}
        <a href="{{ route('notifikasi.index') }}" data-ganti class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100" title="Notifikasi">
            <x-ikon nama="bell" class="size-5" />

            @if ($jumlahBelumDibaca > 0)
                <span class="absolute top-0.5 right-0.5 min-w-4.5 rounded-full bg-red-600 px-1 text-center text-[10px] leading-4.5 font-bold text-white">
                    {{ $jumlahBelumDibaca > 99 ? '99+' : $jumlahBelumDibaca }}
                </span>
            @endif
        </a>

        {{-- Menu akun --}}
        <details data-dropdown class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg p-1 hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-50 text-sm font-bold text-navy-800">
                    {{ strtoupper(substr($user->nama_user, 0, 1)) }}
                </span>

                <span class="hidden text-left leading-tight sm:block">
                    <span class="block max-w-40 truncate text-sm font-semibold text-slate-800">{{ $user->nama_user }}</span>
                    <span class="block text-xs text-slate-500">Area {{ $namaPeran }}</span>
                </span>

                <x-ikon nama="chevron-down" class="hidden size-4 text-slate-500 sm:block" />
            </summary>

            <div class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                <div class="border-b border-slate-100 px-4 py-3">
                    <p class="text-xs text-slate-500">Masuk sebagai</p>
                    <p class="truncate text-sm font-semibold text-slate-800">{{ $user->nama_user }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-3 text-sm font-medium text-red-600 hover:bg-red-50">
                        <x-ikon nama="log-out" class="size-4" />
                        Keluar
                    </button>
                </form>
            </div>
        </details>

    </div>

</header>
