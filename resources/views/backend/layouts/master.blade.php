<!doctype html>
<html lang="en" data-template="vertical-menu-template" class="layout-navbar-fixed layout-menu-fixed layout-compact" data-bs-theme="{{ $appSettings['theme_mode'] ?? 'light' }}">

<head>
    @include('backend.partials.styles');

    @php
        $fontFamily = $appSettings['font_family'] ?? 'Montserrat';
        $primaryColor = $appSettings['primary_color'] ?? '#696cff';
    @endphp

    @if($fontFamily !== 'Montserrat')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family={{ rawurlencode($fontFamily) }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif

    <style>
        :root, [data-bs-theme="light"], [data-bs-theme="dark"] {
            --bs-primary: {{ $primaryColor }};
            --bs-body-font-family: "{{ $fontFamily }}", sans-serif;
            --bs-font-sans-serif: "{{ $fontFamily }}", sans-serif;
        }
        body {
            font-family: "{{ $fontFamily }}", sans-serif !important;
        }
        .app-brand-text {
            font-family: "{{ $fontFamily }}", sans-serif;
        }
        .layout-menu .menu-inner {
            font-size: 0.875rem;
        }
        .layout-menu .menu-inner .menu-header {
            margin: 1.25rem 0 0.25rem 0;
            padding: 0 1.25rem;
        }
        .layout-menu .menu-inner .menu-header-text {
            font-size: 0.66rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .layout-menu .menu-inner > .menu-item > .menu-link {
            padding: 0.55rem 1.25rem;
            font-size: 0.875rem;
        }
        .layout-menu .menu-inner .menu-sub .menu-link {
            padding-top: 0.4rem;
            padding-bottom: 0.4rem;
            font-size: 0.75rem;
        }
        .layout-menu .menu-inner .menu-sub .menu-link > div {
            font-size: 0.75rem;
        }
        .layout-menu .menu-inner .menu-sub {
            margin: 0 0 0.25rem 0;
        }
        .layout-menu .menu-inner .menu-sub .menu-item > .menu-link::before {
            inset-inline-start: 1.1rem;
        }
        .layout-menu .menu-inner .menu-icon {
            font-size: 1.1rem;
            margin-right: 0.75rem;
        }
        .layout-menu .menu-inner > .menu-item {
            margin-bottom: 0.125rem;
        }
        .layout-menu .menu-inner .menu-link .menu-toggle-icon::after {
            font-size: 0.75rem;
        }
        .layout-menu .menu-sub > .menu-item > .menu-link::before {
            top: 0.8rem;
            position: absolute;
        }
        .layout-menu .menu-inner > .menu-item.active > .menu-link:not(.menu-toggle) {
            background: rgba(var(--bs-primary-rgb), 0.12) !important;
            color: var(--bs-primary) !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }
        .layout-menu .menu-inner > .menu-item.active > .menu-link .menu-icon {
            color: var(--bs-primary) !important;
        }
        .layout-menu .menu-inner > .menu-item.active > .menu-link > div {
            color: var(--bs-primary) !important;
        }
        .layout-menu .menu-inner .menu-sub .menu-item.active > .menu-link {
            background: rgba(var(--bs-primary-rgb), 0.12) !important;
            color: var(--bs-primary) !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }
        .layout-menu .menu-inner .menu-sub .menu-item.active > .menu-link .menu-icon {
            color: var(--bs-primary) !important;
        }
        .layout-menu .menu-inner .menu-sub .menu-item.active > .menu-link > div {
            color: var(--bs-primary) !important;
        }
        @media print {
            .no-print, .layout-menu, .layout-navbar, .layout-footer, .menu, aside {
                display: none !important;
            }
            body { padding: 0 !important; margin: 0 !important; }
            .layout-page, .content-wrapper, .container-xxl { padding: 0 !important; margin: 0 !important; }
            .card { border: none !important; box-shadow: none !important; }
            .ledger-table, .table { font-size: 11px; }
        }
    </style>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">
            @include('backend.partials.sidebar') 
            <div class="layout-page">
                @include('backend.partials.navbar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                </div>
                @include('backend.partials.footer') 
                <div class="content-backdrop fade"></div>
            </div> 
        </div>
        
        @include('backend.partials.scripts')
        <script>
            (function () {
                var theme = {{ Illuminate\Support\Js::from($appSettings['theme_mode'] ?? 'light') }};
                var key = 'templateCustomizer-' + (window.templateName || 'vertical-menu-template') + '--Theme';
                try { localStorage.removeItem(key); } catch (e) {}
                document.documentElement.setAttribute('data-bs-theme', theme);
            })();
        </script>
        <script>
            (function () {
                var btn = document.getElementById('nav-fullscreen');
                if (btn) {
                    btn.addEventListener('click', function () {
                        var icon = btn.querySelector('.ti');
                        if (!document.fullscreenElement) {
                            (document.documentElement.requestFullscreen || document.documentElement.webkitRequestFullscreen).call(document.documentElement);
                            if (icon) icon.classList.replace('tabler-maximize', 'tabler-minimize');
                        } else {
                            (document.exitFullscreen || document.webkitExitFullscreen).call(document);
                            if (icon) icon.classList.replace('tabler-minimize', 'tabler-maximize');
                        }
                    });
                    document.addEventListener('fullscreenchange', function () {
                        var icon = btn.querySelector('.ti');
                        if (!document.fullscreenElement && icon) icon.classList.replace('tabler-minimize', 'tabler-maximize');
                    });
                }
            })();
        </script>
        @yield('scripts')
</body>

</html>