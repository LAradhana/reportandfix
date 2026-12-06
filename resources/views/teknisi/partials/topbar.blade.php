@php
    $user = Auth::user();
@endphp
<header class="devisi-topbar">

    <div class="topbar-title">

        <h1>
            Dashboard OPD
        </h1>

        <p>
            Kelola dan pantau tugas perbaikan Anda.
        </p>

    </div>


    <div class="topbar-user">

        @include('partials.lonceng')

        <div class="topbar-division">
            <span class="division-icon">
                ▦
            </span>

            <span>
                {{ $user->nama_user }}
            </span>
        </div>


        <div class="topbar-user-info">

            <strong>
                {{ $user->nama_user }}
            </strong>

            <span>
                {{ $user->email }}
            </span>

        </div>


        <div class="topbar-avatar">
            {{ strtoupper(substr($user->nama_user, 0, 1)) }}

        </div>

    </div>

</header>
