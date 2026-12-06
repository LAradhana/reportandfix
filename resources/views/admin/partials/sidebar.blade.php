<aside class="admin-sidebar">

    {{-- Logo --}}
    <div class="sidebar-brand">
        <div class="brand-mark">
            ⚡
        </div>

        <div class="brand-text">
            REPORT<span>&amp;FIX</span>
        </div>
    </div>


    {{-- Role --}}
    <div class="sidebar-role">
        <span class="role-dot"></span>
        ADMIN SYSTEM
    </div>


    {{-- Navigation --}}
    <nav class="sidebar-nav">

        <a
            href="{{ route('admin.dashboard') }}"
            class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"
        >
            <span>⌂</span>
            Dashboard
        </a>


        <a
            href="{{ route('admin.laporan.index') }}"
            class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}"
        >
            <span>▣</span>
            Laporan
        </a>


        <a
            href="{{ route('admin.akun.index') }}"
            class="nav-item {{ request()->is('admin/akun*') ? 'active' : '' }}"
        >
            <span>👤</span>
            Data Akun
        </a>


        <a
            href="{{ route('admin.ruangan.index') }}"
            class="nav-item {{ request()->is('admin/ruangan*') ? 'active' : '' }}"
        >
            <span>🚪</span>
            Data Ruangan
        </a>


        <a
            href="{{ route('admin.barang.index') }}"
            class="nav-item {{ request()->is('admin/barang*') ? 'active' : '' }}"
        >
            <span>📦</span>
            Data Barang
        </a>



    </nav>


    {{-- Bottom Menu --}}
    <div class="sidebar-bottom">

        <form
            method="POST"
            action="{{ route('logout') }}"
        >
            @csrf

            <button
                type="submit"
                class="logout-link"
            >
                ⇥ &nbsp; Logout
            </button>

        </form>

    </div>

</aside>