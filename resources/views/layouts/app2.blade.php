<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>@yield('title', 'Teacher Dashboard | Teacher Assistant')</title>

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
            --nav-bg: rgba(255,255,255,.93);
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
            --nav-bg: rgba(7,17,31,.9);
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

        .teacher-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            background: var(--nav-bg);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(18px);
        }

        .teacher-nav-inner {
            max-width: 1450px;
            margin: auto;
            padding: 13px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .teacher-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--text) !important;
            font-size: 18px;
            font-weight: 800;
            white-space: nowrap;
        }

        .teacher-brand-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(135deg,#168cff,#00cdb5);
            box-shadow: 0 5px 20px rgba(0,150,255,.22);
        }

        .teacher-nav-links {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .teacher-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 12px;
            border-radius: 9px;
            color: var(--muted) !important;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .teacher-nav-link:hover,
        .teacher-nav-link.active {
            background: var(--surface-soft);
            color: var(--accent) !important;
        }

        .teacher-nav-link.primary {
            background: linear-gradient(135deg,#168cff,#087edb);
            color: white !important;
            box-shadow: 0 5px 16px rgba(0,130,230,.2);
        }

        .teacher-nav-link.primary:hover {
            opacity: .9;
            color: white !important;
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

        .teacher-content {
            min-height: calc(100vh - 120px);
            color: var(--text);
        }

        .teacher-footer {
            padding: 22px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--border);
        }

        /* Convert existing Breeze/Tailwind white cards into glass surfaces. */

        html[data-theme="dark"] .bg-white,
        html[data-theme="dark"] .bg-gray-50 {
            background: var(--surface) !important;
            color: var(--text) !important;
            backdrop-filter: blur(15px);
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

        html[data-theme="dark"] table thead {
            background: rgba(255,255,255,.05) !important;
        }

        @media(max-width: 950px) {
            .teacher-nav-inner {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 17px;
            }

            .teacher-nav-links {
                width: 100%;
            }

            .teacher-nav-link {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body class="font-sans antialiased">

    <nav class="teacher-navbar">

        <div class="teacher-nav-inner">

            <a href="{{ route('exams.index') }}" class="teacher-brand">
                <span class="teacher-brand-icon">T</span>
                <span>Teacher Assistant</span>
            </a>

            <div class="teacher-nav-links">

                <a href="{{ route('exams.create') }}"
                   class="teacher-nav-link primary">
                    + Add Exam
                </a>

                <a href="{{ route('exams.index') }}"
                   class="teacher-nav-link {{ request()->routeIs('exams.index', 'exams.edit') ? 'active' : '' }}">
                    My Exams
                </a>

                <a href="{{ route('teacher.results.index') }}"
                   class="teacher-nav-link {{ request()->routeIs('teacher.results.*', 'exams.results') ? 'active' : '' }}">
                    Results
                </a>

                <a href="{{ route('home') }}"
                   class="teacher-nav-link">
                    Public Website
                </a>

                <button type="button"
                        class="theme-toggle"
                        onclick="togglePlatformTheme()">
                    <span id="themeIcon">☀</span>
                    <span id="themeText">Light Mode</span>
                </button>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="teacher-nav-link">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>

        </div>

    </nav>

    <main class="teacher-content">

        @isset($header)
            <div style="max-width:1400px;margin:auto;padding:25px 25px 0;">
                {{ $header }}
            </div>
        @endisset

        {{ $slot }}

    </main>

    <footer class="teacher-footer">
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
