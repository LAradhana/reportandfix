<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Beranda') - Report &amp; Fix
    </title>

    @vite([
        'resources/css/pelapor/app.css',
        'resources/css/pelapor/navbar.css',
        'resources/css/pelapor/footer.css',
        'resources/css/lonceng.css',
    ])

    @stack('styles')

</head>

<body>

    @include('pelapor.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('pelapor.partials.footer')

    @stack('scripts')

</body>

</html>