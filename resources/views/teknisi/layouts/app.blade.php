<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Teknisi') - Report &amp; Fix
    </title>

    @vite([
        'resources/css/teknisi/app.css',
        'resources/css/teknisi/sidebar.css',
        'resources/css/teknisi/topbar.css',
        'resources/css/teknisi/footer.css',
        'resources/css/lonceng.css',
    ])

    @stack('styles')
</head>

<body>

    <div class="devisi-layout">

        @include('teknisi.partials.sidebar')

        <div class="devisi-main">

            @include('teknisi.partials.topbar')

            <main class="devisi-content">
                @yield('content')
            </main>

            @include('teknisi.partials.footer')

        </div>

    </div>

    @stack('scripts')

</body>

</html>