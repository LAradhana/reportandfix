@php
    $user = Auth::User();
@endphp
<footer class="devisi-footer">

    <span>
        © {{ date('Y') }} LAPORINFRA — Sistem Pengaduan Infrastruktur Publik
    </span>

    <span>
        Teknisi · {{ $user->nama_user }}
    </span>

</footer>