<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>@yield('title', config('app.name', 'Teacher Assistant'))</title>

    <script>
        (function () {
            const savedTheme = localStorage.getItem('teacher-platform-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
            --page-bg: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: #f0f4f9;
            --text: #172337;
            --muted: #66758a;
            --border: #dce4ee;
            --nav-bg: rgba(255,255,255,.92);
            --accent: #087edb;
            --accent-hover: #0668b8;
            --shadow: 0 12px 35px rgba(25,45,75,.08);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --page-bg: #07111f;
            --surface: rgba(17,32,52,.88);
            --surface-soft: rgba(255,255,255,.055);
            --text: #eaf2ff;
            --muted: #9aacc2;
            --border: rgba(150,190,230,.15);
            --nav-bg: rgba(7,17,31,.88);
            --accent: #43b8ff;
            --accent-hover: #72ccff;
            --shadow: 0 15px 45px rgba(0,0,0,.24);
        }

        body {
            font-family: Figtree, sans-serif;
            background: var(--page-bg) !important;
            color: var(--text) !important;
            min-height: 100vh;
            transition: background .2s, color .2s;
        }

        .site-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            background: var(--nav-bg);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(18px);
        }

        .site-nav-inner {
            max-width: 1400px;
            margin: auto;
            padding: 13px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .site-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--text) !important;
            font-weight: 800;
            font-size: 18px;
            white-space: nowrap;
        }

        .site-brand-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(135deg,#168cff,#00cdb5);
            box-shadow: 0 5px 20px rgba(0,150,255,.22);
        }

        .site-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .site-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border-radius: 9px;
            color: var(--muted) !important;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .site-nav-link:hover,
        .site-nav-link.active {
            background: var(--surface-soft);
            color: var(--accent) !important;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-soft);
            color: var(--text);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .theme-toggle:hover {
            border-color: var(--accent);
        }

        .site-content {
            min-height: calc(100vh - 120px);
            color: var(--text);
        }

        .site-footer {
            padding: 22px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--border);
        }

        /* Tailwind component compatibility */

        html[data-theme="dark"] .bg-white,
        html[data-theme="dark"] .bg-gray-50 {
            background: var(--surface) !important;
            color: var(--text) !important;
        }

        html[data-theme="dark"] .bg-gray-100,
        html[data-theme="dark"] .bg-gray-200 {
            background: var(--page-bg) !important;
        }

        html[data-theme="dark"] .text-gray-800,
        html[data-theme="dark"] .text-gray-900,
        html[data-theme="dark"] .text-black {
            color: var(--text) !important;
        }

        html[data-theme="dark"] .text-gray-700,
        html[data-theme="dark"] .text-gray-600,
        html[data-theme="dark"] .text-gray-500 {
            color: var(--muted) !important;
        }

        html[data-theme="dark"] .border-gray-100,
        html[data-theme="dark"] .border-gray-200,
        html[data-theme="dark"] .border-gray-300 {
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] input,
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] select {
            background-color: #0c1b2d;
            color: var(--text);
            border-color: var(--border);
        }

        html[data-theme="light"] body {
            background: var(--page-bg) !important;
        }

        @media(max-width: 850px) {
            .site-nav-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
                padding: 14px 17px;
            }

            .site-nav-links {
                width: 100%;
            }

            .site-nav-link {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body class="font-sans antialiased">

    <nav class="site-navbar">

        <div class="site-nav-inner">

            <a href="{{ route('home') }}" class="site-brand">
                <span class="site-brand-icon">T</span>
                <span>Teacher Assistant</span>
            </a>

            <div class="site-nav-links">

                <a href="{{ route('home') }}"
                   class="site-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('public.teachers') }}"
                   class="site-nav-link {{ request()->routeIs('public.teachers', 'public.teacher.exams') ? 'active' : '' }}">
                    All Teachers
                </a>

                <a href="{{ route('public.exams') }}"
                   class="site-nav-link {{ request()->routeIs('public.exams') ? 'active' : '' }}">
                    All Exams
                </a>

                @auth
                    <a href="{{ route('exams.index') }}" class="site-nav-link">
                        Teacher Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="site-nav-link">
                        Teacher Login
                    </a>
                @endauth

                <button type="button"
                        class="theme-toggle"
                        onclick="togglePlatformTheme()">
                    <span id="themeIcon">☀</span>
                    <span id="themeText">Light Mode</span>
                </button>

            </div>

        </div>

    </nav>

    <main class="site-content">

        @isset($header)
            <div style="max-width:1400px;margin:auto;padding:25px 25px 0;">
                {{ $header }}
            </div>
        @endisset

        {{ $slot }}

    </main>

    <footer class="site-footer">
        Developed by Tanvir Ahmed (tanvirahmed2483@gmail.com).
    </footer>

    <script>
        function applyPlatformTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);

            localStorage.setItem('teacher-platform-theme', theme);

            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');

            if (icon && text) {
                icon.textContent = theme === 'dark' ? '☀' : '☾';
                text.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
            }
        }

        function togglePlatformTheme() {
            const current = document.documentElement.getAttribute('data-theme');
            applyPlatformTheme(current === 'dark' ? 'light' : 'dark');
        }

        document.addEventListener('DOMContentLoaded', function () {
            applyPlatformTheme(
                localStorage.getItem('teacher-platform-theme') || 'dark'
            );
        });
    </script>

</body>
</html>
