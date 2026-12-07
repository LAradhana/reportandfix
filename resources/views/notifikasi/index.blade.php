@extends('layouts.app')

@section('title', 'Notifikasi')
@section('deskripsi', 'Pemberitahuan terbaru untuk akun Anda.')

@section('content')

    <div class="kartu">
        <div class="kartu-kepala">
            <div>
                <h2 class="kartu-judul">Daftar notifikasi</h2>
                <p class="kartu-sub">{{ $jumlahBelumDibaca }} belum dibaca</p>
            </div>

            @if ($jumlahBelumDibaca > 0)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <button type="submit" class="tombol tombol-garis tombol-kecil">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        @if ($notifikasi->isEmpty())
            <x-kosong judul="Belum ada notifikasi" pesan="Pemberitahuan tentang laporan akan muncul di sini." />
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($notifikasi as $item)
                    <a href="{{ route('notifikasi.buka', $item->id) }}"
                        @class([
                            'flex items-start gap-3 border-l-4 px-5 py-4 hover:bg-slate-50',
                            'border-aksen bg-orange-50/50' => ! $item->read_at,
                            'border-transparent' => $item->read_at,
                        ])>
                        <x-ikon nama="bell" @class(['mt-0.5 size-4 shrink-0', 'text-aksen' => ! $item->read_at, 'text-slate-400' => $item->read_at]) />

                        <span class="min-w-0">
                            <span @class(['block text-sm', 'font-semibold text-slate-900' => ! $item->read_at, 'text-slate-700' => $item->read_at])>
                                {{ $item->data['pesan'] ?? '-' }}
                            </span>
                            <span class="mt-0.5 block text-xs text-slate-500">{{ $item->created_at->diffForHumans() }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

@endsection
