<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="theme-color" content="#206bc4"/>

    <title>@yield('title', 'Music Of Station 會員系統')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        const theme = localStorage.getItem('tablerTheme') || 'auto';
        if (theme === 'auto') {
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-bs-theme', systemDark ? 'dark' : 'light');
        } else {
            document.documentElement.setAttribute('data-bs-theme', theme);
        }
    </script>

    <style>
        @media (min-width: 992px) {
            .page-wrapper > .navbar {
                /* 往左延伸 20px (足以涵蓋所有 15~17px 的卷軸誤差)，讓它藏進側邊欄底下 */
                margin-left: -20px !important;
                /* 把左側被吃掉的空間補回來，確保 Navbar 裡面的圖示與頭像不會跟著往左偏 */
                padding-left: 20px !important;
                border-left: none !important;
            }
        }
    </style>
</head>
<body class="layout-fluid">
    <div class="page">
        @include('layouts.partials.sidebar')

        <div class="page-wrapper">

            @include('layouts.partials.header')

            @hasSection('page-header')
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        @yield('page-header')
                    </div>
                </div>
            @endif

            <div class="page-body">
                <div class="container-xl">
                    @yield('content')
                </div>
            </div>

            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.alerts')
    @yield('scripts')
</body>
</html>
