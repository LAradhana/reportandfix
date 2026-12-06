@php
    $user = Auth::User();
@endphp
<footer class="devisi-footer">

    <span>
        © {{ date('Y') }} Report &amp; Fix — Helpdesk Fasilitas Kampus
    </span>

    <span>
        Teknisi · {{ $user->nama_user }}
    </span>

</footer>