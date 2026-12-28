
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel')</title>

    <script>
        (() => {
            const root = document.documentElement;
            const stored = localStorage.getItem('lte-theme');

            const theme = stored === 'dark' || stored === 'light'
                ? stored
                : window.matchMedia('(prefers-color-scheme: dark)').matches
                    ? 'dark'
                    : 'light';

            root.setAttribute('data-bs-theme', theme);
            root.style.colorScheme = theme;
        })();
    </script>

    <meta name="color-scheme" content="light dark">

    {{-- Fonts --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css">

    {{-- OverlayScrollbars --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        {{-- Navbar --}}
        @include('partials.admin-navbar')

        {{-- Sidebar --}}
        @include('partials.admin-sidebar')

        {{-- Dynamic Main Content --}}
        <main class="app-main">

            @yield('content')

        </main>

        {{-- Footer --}}
        @include('partials.admin-footer')

    </div>

    {{-- Required JS --}}
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

    <script src="{{ asset('js/adminlte.js') }}"></script>

    @stack('scripts')

</body>
</html>
