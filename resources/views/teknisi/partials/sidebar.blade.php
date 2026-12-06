@php
    $user = Auth::user();
@endphp
<aside class="devisi-sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">

        <a href="{{ route('teknisi.laporan') }}" class="sidebar-logo-link">

            <div class="sidebar-logo-icon">
                ⚡
            </div>

            <div class="sidebar-logo-text">
                REPORT<span>&amp;FIX</span>
            </div>

        </a>

    </div>


    <!-- Admin Info -->
    <div class="sidebar-admin-card">

        <span class="sidebar-admin-label">
            TEKNISI
        </span>

        <strong>
            {{ $user->nama_user }}
        </strong>

    </div>


    <!-- Navigation -->
    <nav class="sidebar-navigation">

        <a href="{{ route('teknisi.laporan') }}"
            class="sidebar-nav-item {{ request()->is('teknisi/laporan*') ? 'active' : '' }}">

            <span class="sidebar-nav-icon">
                ▣
            </span>

            <span>
                Laporan
            </span>

        </a>

    </nav>


    <!-- Bottom Navigation -->
    <div class="sidebar-bottom">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-bottom-item logout" style="border: none" type="submit">

                    <span>
                        ↪
                    </span>

                    <span>
                        Logout
                    </span>

            </button>
        </form>

    </div>

</aside>
