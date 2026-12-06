{{-- Satu halaman untuk ketiga peran: layout dipilih sesuai peran (admin/pelapor/teknisi) --}}
@extends(auth()->user()->role . '.layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('page-description', 'Pemberitahuan terbaru untuk akun Anda.')

@section('content')

    <div class="notif-page">

        <div class="notif-header">
            <div>
                <h1>Notifikasi</h1>
                <p>{{ $jumlahBelumDibaca }} belum dibaca</p>
            </div>

            @if ($jumlahBelumDibaca > 0)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <button type="submit" class="notif-tombol">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        @if (session('success'))
            <div class="notif-flash">{{ session('success') }}</div>
        @endif

        <div class="notif-list">
            @forelse ($notifikasi as $item)
                <a href="{{ route('notifikasi.buka', $item->id) }}" class="notif-item {{ $item->read_at ? '' : 'belum-dibaca' }}">
                    <span class="notif-pesan">{{ $item->data['pesan'] ?? '-' }}</span>
                    <span class="notif-waktu">{{ $item->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="notif-kosong">Belum ada notifikasi.</p>
            @endforelse
        </div>

    </div>

@endsection
