@php
    $user = Auth::user();
@endphp
<header class="devisi-header">

    <div class="header-title">

        <h1>
            Dashboard OPD
        </h1>

        <p>
            Kelola dan pantau tugas perbaikan Anda.
        </p>

    </div>

    <div class="header-user">

        <div class="division-badge">
            🏢
            <span>{{ $user->nama_user }}</span>
        </div>

        <div class="user-info">
            <strong>Admin OPD</strong>
            <span>{{ $user->email }}</span>
        </div>

        <div class="user-avatar">
            {{ strtoupper(substr($user->nama_user, 0, 1)) }}

        </div>

    </div>

</header>
