<header class="admin-header">

    <div class="header-left">


        <h1>
            @yield('page-title', 'Dashboard Admin')
        </h1>

        <p class="header-description">
            @yield(
                'page-description',
                'Kelola dan pantau laporan kerusakan fasilitas kampus.'
            )
        </p>

    </div>


    <div class="admin-user">

        @include('partials.lonceng')

        <div class="admin-user-info">

            <strong>
                {{ $user->nama_user }}
            </strong    >

            <span>
                {{ $user->email }}
            </span>

        </div>


        <div class="admin-avatar">

            {{ strtoupper(
                substr(
                   $user->nama_user,
                    0,
                    1
                )
            ) }}

        </div>

    </div>

</header>