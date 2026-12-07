{{-- Sidebar: menu dikelompokkan, isinya sesuai peran ($user, $namaPeran, $jumlahBelumDibaca dari layout) --}}
@php
    // teknisi membuka detail laporan yang sudah Selesai/Tidak Selesai → menu Riwayat yang aktif, bukan Daftar Tugas
    $detailBerakhir = request()->routeIs('teknisi.detail-laporan')
        && in_array(\App\Models\Laporan::whereKey(request()->route('id_laporan'))->value('id_status'), [4, 6]);

    // [label, nama route, pola alamat untuk menandai menu aktif, ikon, angka di kanan (opsional)]
    $menu = match ($user->role) {
        'admin' => [
            'Utama' => [
                ['Dashboard', 'admin.dashboard', 'admin/dashboard', 'layout-dashboard'],
                // jumlah laporan yang belum diteruskan (status Dilaporkan)
                ['Laporan Masuk', 'admin.laporan.masuk', 'admin/laporan-masuk', 'clipboard-list',
                    \App\Models\Laporan::where('id_status', 1)->count()],
                ['Semua Laporan', 'admin.laporan.index', ['admin/laporan', 'admin/laporan/*'], 'inbox'],
            ],
            'Data Master' => [
                ['Data Akun', 'admin.akun.index', 'admin/akun*', 'users'],
                ['Data Ruangan', 'admin.ruangan.index', 'admin/ruangan*', 'door-open'],
                ['Data Barang', 'admin.barang.index', 'admin/barang*', 'package'],
            ],
        ],
        'teknisi' => [
            'Utama' => [
                ['Dashboard', 'teknisi.dashboard', 'teknisi/dashboard', 'layout-dashboard'],
                // jumlah tugas yang belum dimulai (status Ditugaskan)
                ['Daftar Tugas', 'teknisi.laporan', $detailBerakhir ? 'teknisi/laporan*' : ['teknisi/laporan*', 'teknisi/detail-laporan/*'], 'wrench',
                    \App\Models\Laporan::where('id_teknisi', $user->id_user)->where('id_status', 2)->count()],
                ['Riwayat', 'teknisi.riwayat', $detailBerakhir ? ['teknisi/riwayat', 'teknisi/detail-laporan/*'] : 'teknisi/riwayat', 'history'],
            ],
        ],
        default => [
            'Laporan' => [
                ['Laporan Saya', 'pelapor.laporan-saya', 'pelapor/laporan*', 'clipboard-list'],
                ['Buat Laporan', 'pelapor.form-laporan', 'lapor', 'plus'],
            ],
        ],
    };

    $menu['Pengaturan'] = [
        ['Notifikasi', 'notifikasi.index', 'notifikasi*', 'bell', $jumlahBelumDibaca],
    ];
@endphp

<aside id="sidebar"
    class="fixed top-16 bottom-0 left-0 z-30 flex w-64 -translate-x-full flex-col bg-navy-800 px-3 py-5 text-navy-100 transition-transform lg:translate-x-0">

    <div class="border-b border-white/10 px-3 pb-4">
        <p class="text-[11px] font-semibold tracking-wider text-navy-200 uppercase">Dashboard</p>
        <p class="mt-1 text-lg font-bold text-white">{{ $namaPeran }}</p>
    </div>

    <nav class="mt-4 flex-1 space-y-5 overflow-y-auto">
        @foreach ($menu as $kelompok => $daftar)
            <div>
                <p class="px-3 text-[11px] font-semibold tracking-wider text-navy-200 uppercase">{{ $kelompok }}</p>

                <div class="mt-2 space-y-1">
                    @foreach ($daftar as $item)
                        @php
                            [$label, $namaRoute, $pola, $ikon] = $item;
                            $jumlah = $item[4] ?? 0;
                            $aktif = request()->is(...(array) $pola);
                        @endphp

                        {{-- data-ganti: pindah menu tidak menambah riwayat browser (lihat skrip di layouts/app) --}}
                        <a href="{{ route($namaRoute) }}" data-ganti
                            @class([
                                'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                                'bg-white text-navy-900 shadow-sm' => $aktif,
                                'text-navy-100 hover:bg-white/10 hover:text-white' => ! $aktif,
                            ])>
                            <x-ikon :nama="$ikon" class="size-5 shrink-0" />

                            <span class="flex-1">{{ $label }}</span>

                            @if ($jumlah > 0)
                                <span class="rounded-full bg-red-600 px-1.5 text-xs font-bold text-white">{{ $jumlah }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 pt-3">
        @csrf

        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-navy-100 hover:bg-white/10 hover:text-white">
            <x-ikon nama="log-out" class="size-5" />
            Keluar
        </button>
    </form>

</aside>
