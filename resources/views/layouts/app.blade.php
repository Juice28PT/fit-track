<!DOCTYPE html>
{{-- data-ft-theme="dark" define o tema escuro por defeito antes de o JS correr --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-ft-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- ================================================================= --}}
        {{-- VARIÁVEIS E ESTILOS GLOBAIS DO TEMA (ESCURO / CLARO)              --}}
        {{-- ================================================================= --}}
        <style>
            /* Tema Escuro (ginásio) */
            :root,
            html[data-ft-theme="dark"] {
                --ft-bg-page: #09090b;
                --ft-bg-card: #18181b;
                --ft-bg-soft: #111114;
                --ft-border: #27272a;
                --ft-text-main: #ffffff;
                --ft-text-muted: #a1a1aa;
                --ft-accent-meals: #a3e635;
                --ft-accent-workouts: #34d399;
            }

            /* Tema Claro */
            html[data-ft-theme="light"] {
                --ft-bg-page: #f4f4f5;
                --ft-bg-card: #ffffff;
                --ft-bg-soft: #f4f4f5;
                --ft-border: #d4d4d8;
                --ft-text-main: #18181b;
                --ft-text-muted: #52525b;
                --ft-accent-meals: #4d7c0f;
                --ft-accent-workouts: #047857;
            }

            /* Força a cor de fundo e borda da barra de navegação e do cabeçalho */
            nav.ft-topbar,
            header.ft-topbar {
                background-color: var(--ft-bg-card) !important;
                border-color: var(--ft-border) !important;
                color: var(--ft-text-main) !important;
                transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
            }

            /* Garante que textos e ícones no topo seguem a cor do tema */
            nav.ft-topbar a,
            nav.ft-topbar button,
            header.ft-topbar h2 {
                color: var(--ft-text-main);
            }

            /* Classes reutilizáveis nas páginas */
            .ft-page {
                background-color: var(--ft-bg-page);
                color: var(--ft-text-main);
                transition: background-color 0.2s ease, color 0.2s ease;
            }

            .ft-card {
                background-color: var(--ft-bg-card);
                border: 1px solid var(--ft-border);
                transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
            }

            .ft-soft-box {
                background-color: var(--ft-bg-soft);
                border: 1px solid var(--ft-border);
                transition: background-color 0.2s ease, border-color 0.2s ease;
            }

            .ft-title { color: var(--ft-text-main); }
            .ft-muted { color: var(--ft-text-muted); }

            .ft-badge {
                background-color: var(--ft-bg-soft);
                border: 1px solid var(--ft-border);
                color: var(--ft-accent-meals);
            }

            .ft-btn-toggle {
                background-color: var(--ft-bg-soft);
                border: 1px solid var(--ft-border);
                color: var(--ft-text-main);
            }

            .ft-btn-toggle:hover {
                border-color: var(--ft-accent-meals);
            }

            .ft-accent-meals { color: var(--ft-accent-meals); }
            .ft-accent-workouts { color: var(--ft-accent-workouts); }
            .ft-card-meals:hover { border-color: var(--ft-accent-meals); }
            .ft-card-workouts:hover { border-color: var(--ft-accent-workouts); }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen ft-page">
            {{-- Barra de navegação superior --}}
            @include('layouts.navigation')

            <!-- Page Heading (<x-slot name="header">) -->
            @isset($header)
                <header class="shadow ft-topbar border-b">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- ================================================================= --}}
        {{-- SCRIPT GLOBAL PARA ALTERNAR E GUARDAR O TEMA (ESCURO / CLARO)       --}}
        {{-- ================================================================= --}}
        <script>
            const FT_THEME_KEY = 'fittrack_theme';

            function updateThemeButtonUI(theme) {
                const label = document.getElementById('theme-toggle-label');
                const sunIcon = document.getElementById('icon-sun');
                const moonIcon = document.getElementById('icon-moon');

                if (!label || !sunIcon || !moonIcon) return;

                if (theme === 'light') {
                    label.textContent = 'Dark theme';
                    moonIcon.classList.remove('hidden');
                    sunIcon.classList.add('hidden');
                } else {
                    label.textContent = 'Light theme';
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                }
            }

            function applyFitTrackTheme(theme) {
                const validTheme = theme === 'light' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-ft-theme', validTheme);
                localStorage.setItem(FT_THEME_KEY, validTheme);
                updateThemeButtonUI(validTheme);
            }

            function toggleFitTrackTheme() {
                const current = document.documentElement.getAttribute('data-ft-theme') || 'dark';
                const nextTheme = current === 'dark' ? 'light' : 'dark';
                applyFitTrackTheme(nextTheme);
            }

            document.addEventListener('DOMContentLoaded', function () {
                const savedTheme = localStorage.getItem(FT_THEME_KEY) || 'dark';
                applyFitTrackTheme(savedTheme);
            });
        </script>
    </body>
</html>