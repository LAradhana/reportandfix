{{-- Ikon lonceng + jumlah notifikasi yang belum dibaca (dipakai ketiga peran) --}}
@php
    $jumlahLonceng = auth()->user()->unreadNotifications()->count();
@endphp

<a href="{{ route('notifikasi.index') }}" class="lonceng {{ request()->is('notifikasi*') ? 'aktif' : '' }}" title="Notifikasi">
    <span aria-hidden="true">🔔</span>

    @if ($jumlahLonceng > 0)
        <span class="lonceng-jumlah">{{ $jumlahLonceng > 99 ? '99+' : $jumlahLonceng }}</span>
    @endif
</a>
