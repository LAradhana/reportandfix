{{--
    Tampilan saat daftar masih kosong.
    Contoh: <x-kosong judul="Belum ada laporan" pesan="Laporan yang Anda kirim akan muncul di sini." />
--}}
@props(['judul' => 'Belum ada data', 'pesan' => null])

<div class="flex flex-col items-center px-6 py-12 text-center">
    <x-ikon nama="inbox" class="size-8 text-slate-400" />

    <p class="mt-3 font-semibold text-slate-700">{{ $judul }}</p>

    @if ($pesan)
        <p class="mt-1 text-sm text-slate-500">{{ $pesan }}</p>
    @endif

    {{ $slot }}
</div>
