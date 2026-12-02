<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-ft-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FitTrack') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Aplica o tema guardado antes da renderização para evitar flash branco -->
    <script>
        (function () {
            const saved = localStorage.getItem('fittrack_theme') || 'dark';
            document.documentElement.setAttribute('data-ft-theme', saved === 'light' ? 'light' : 'dark');
        })();
    </script>

    <style>
        :root,
        html[data-ft-theme="dark"] {
            --ft-bg-page: #09090b;
            --ft-bg-card: #18181b;
            --ft-bg-soft: #111114;
            --ft-border: #27272a;
            --ft-text-main: #ffffff;
            --ft-text-muted: #a1a1aa;
            --ft-accent-meals: #a3e635;
            --ft-btn-text: #09090b;
        }

        html[data-ft-theme="light"] {
            --ft-bg-page: #f4f4f5;
            --ft-bg-card: #ffffff;
            --ft-bg-soft: #f4f4f5;
            --ft-border: #d4d4d8;
            --ft-text-main: #18181b;
            --ft-text-muted: #52525b;
            --ft-accent-meals: #4d7c0f;
            --ft-btn-text: #ffffff;
        }

        body.ft-guest-body {
            background-color: var(--ft-bg-page);
            color: var(--ft-text-main);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .ft-guest-card {
            background-color: var(--ft-bg-card);
            border: 1px solid var(--ft-border);
            color: var(--ft-text-main);
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .ft-guest-title {
            color: var(--ft-text-main);
        }

        .ft-guest-muted {
            color: var(--ft-text-muted);
        }

        .ft-guest-accent {
            color: var(--ft-accent-meals);
        }

        .ft-guest-toggle {
            background-color: var(--ft-bg-card);
            border: 1px solid var(--ft-border);
            color: var(--ft-text-main);
            transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .ft-guest-toggle:hover {
            border-color: var(--ft-accent-meals);
        }

        /* Inputs em Login, Register e restantes páginas guest */
        .ft-guest-card input[type="text"],
        .ft-guest-card input[type="email"],
        .ft-guest-card input[type="password"] {
            background-color: var(--ft-bg-soft) !important;
            border: 1px solid var(--ft-border) !important;
            color: var(--ft-text-main) !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .ft-guest-card input[type="text"]:focus,
        .ft-guest-card input[type="email"]:focus,
        .ft-guest-card input[type="password"]:focus {
            border-color: var(--ft-accent-meals) !important;
            box-shadow: 0 0 0 1px var(--ft-accent-meals) !important;
            outline: none !important;
        }

        /* Labels e links */
        .ft-guest-card label {
            color: var(--ft-text-main) !important;
        }

        .ft-guest-card a {
            color: var(--ft-text-muted) !important;
        }

        .ft-guest-card a:hover {
            color: var(--ft-accent-meals) !important;
        }

        /* Botão principal de submissão */
        .ft-guest-card button[type="submit"] {
            background-color: var(--ft-accent-meals) !important;
            color: var(--ft-btn-text) !important;
            font-weight: 800 !important;
            letter-spacing: 0.05em;
        }
    </style>
</head>

<body class="font-sans antialiased ft-guest-body">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <!-- Botão para alternar entre tema escuro e claro -->
        <div class="w-full sm:max-w-md flex justify-end mb-3 mx-auto">
            <button type="button" onclick="toggleFitTrackTheme()"
                class="ft-guest-toggle inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider cursor-pointer">
                <svg id="guest-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v1m0 16v1m8.66-13.66l-.71.71M4.05 19.95l-.71.71M21 12h-1M4 12H3m16.95 7.95l-.71-.71M4.76 4.76l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg id="guest-icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                </svg>
                <span id="guest-theme-label">Light Theme</span>
            </button>
        </div>

        <!-- Logótipo -->
        <div>
            <a href="/" class="ft-guest-title">
                <x-application-logo class="w-20 h-20 fill-current" />
            </a>
        </div>

        <!-- Cartão principal -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-6 shadow-lg overflow-hidden rounded-2xl ft-guest-card">
            {{ $slot }}
        </div>
    </div>

    <script>
        const FT_GUEST_THEME_KEY = 'fittrack_theme';

        function updateGuestThemeUI(theme) {
            const label = document.getElementById('guest-theme-label');
            const sunIcon = document.getElementById('guest-icon-sun');
            const moonIcon = document.getElementById('guest-icon-moon');

            if (!label || !sunIcon || !moonIcon) return;

            if (theme === 'light') {
                label.textContent = 'Dark Theme';
                moonIcon.classList.remove('hidden');
                sunIcon.classList.add('hidden');
            } else {
                label.textContent = 'Light Theme';
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }
        }

        function applyFitTrackTheme(theme) {
            const validTheme = theme === 'light' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-ft-theme', validTheme);
            localStorage.setItem(FT_GUEST_THEME_KEY, validTheme);
            updateGuestThemeUI(validTheme);
        }

        function toggleFitTrackTheme() {
            const current = document.documentElement.getAttribute('data-ft-theme') || 'dark';
            applyFitTrackTheme(current === 'dark' ? 'light' : 'dark');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const saved = localStorage.getItem(FT_GUEST_THEME_KEY) || 'dark';
            applyFitTrackTheme(saved);
        });
    </script>
</body>

</html>