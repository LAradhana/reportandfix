{{-- Satu tugas dalam bentuk kartu (enak dibaca di ponsel). Dipakai di dashboard dan daftar tugas. --}}
<a href="{{ route('teknisi.detail-laporan', $item->id_laporan) }}"
    class="block rounded-xl border border-slate-200 bg-white p-4 transition hover:border-navy-300 hover:shadow-sm">

    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="font-semibold text-slate-900">{{ $item->barang->nama_lengkap ?? 'Lainnya (tidak terdaftar)' }}</p>
            <p class="mt-0.5 text-sm text-slate-500">{{ $item->ruangan->kode_ruangan }} · {{ $item->kategori->nama_kategori }}</p>
        </div>

        <x-status :id="$item->id_status" :nama="$item->statusLaporan->nama_status" />
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
        <span class="font-medium text-slate-700">{{ $item->nomor_tiket }}</span>
        <x-prioritas :nilai="$item->prioritas" />
        <span>Masuk {{ $item->created_at->translatedFormat('j M Y, H:i') }}</span>

        {{-- laporan di riwayat: tampilkan juga kapan statusnya berakhir --}}
        @if (in_array($item->id_status, [4, 6]))
            <span>Berakhir {{ $item->updated_at->translatedFormat('j M Y, H:i') }}</span>
        @endif
    </div>
</a>
