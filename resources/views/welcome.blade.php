<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-ft-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FitTrack — Performance &amp; Nutrition</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Aplica o tema guardado antes da renderização -->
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
                --ft-accent-workouts: #38bdf8;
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
                --ft-accent-workouts: #0284c7;
                --ft-btn-text: #ffffff;
            }

            body.ft-welcome-body {
                background-color: var(--ft-bg-page);
                color: var(--ft-text-main);
                transition: background-color 0.2s ease, color 0.2s ease;
            }

            .ft-card {
                background-color: var(--ft-bg-card);
                border: 1px solid var(--ft-border);
                transition: background-color 0.2s ease, border-color 0.2s ease;
            }

            .ft-title { color: var(--ft-text-main); }
            .ft-muted { color: var(--ft-text-muted); }
            .ft-accent-meals { color: var(--ft-accent-meals); }
            .ft-accent-workouts { color: var(--ft-accent-workouts); }

            .ft-btn-primary {
                background-color: var(--ft-accent-meals);
                color: var(--ft-btn-text);
                font-weight: 800;
                transition: opacity 0.2s ease;
            }
            .ft-btn-primary:hover { opacity: 0.9; }

            .ft-btn-secondary {
                background-color: var(--ft-bg-card);
                border: 1px solid var(--ft-border);
                color: var(--ft-text-main);
                transition: border-color 0.2s ease;
            }
            .ft-btn-secondary:hover {
                border-color: var(--ft-accent-meals);
            }
        </style>
    </head>
    <body class="font-sans antialiased ft-welcome-body min-h-screen flex flex-col justify-between">
        <!-- Barra Superior -->
        <header class="w-full max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <span class="text-xl font-black uppercase tracking-wider ft-title">
                    Fit<span class="ft-accent-meals">Track</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <!-- Botão de Tema -->
                <button
                    type="button"
                    onclick="toggleWelcomeTheme()"
                    class="ft-btn-secondary inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider cursor-pointer"
                >
                    <svg id="welcome-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-13.66l-.71.71M4.05 19.95l-.71.71M21 12h-1M4 12H3m16.95 7.95l-.71-.71M4.76 4.76l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="welcome-icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                    </svg>
                    <span id="welcome-theme-label">Light Theme</span>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="ft-btn-primary px-4 py-2 rounded-xl text-xs uppercase tracking-wider">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ft-btn-secondary px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ft-btn-primary px-4 py-2 rounded-xl text-xs uppercase tracking-wider">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>

        <!-- Conteúdo Principal (Hero + Destaques) -->
        <main class="w-full max-w-6xl mx-auto px-6 py-12">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-xs font-extrabold uppercase tracking-widest ft-accent-meals mb-3">
                    Performance &amp; Nutrition Tracker
                </p>
                <h1 class="text-4xl sm:text-6xl font-black uppercase tracking-tight ft-title leading-tight">
                    Track Your Workouts. <br>
                    <span class="ft-accent-meals">Master Your Nutrition.</span>
                </h1>
                <p class="mt-5 text-base sm:text-lg ft-muted">
                    Log daily meals, monitor calories and macros, and keep full control of your training sessions in one clean dashboard.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="ft-btn-primary px-7 py-3.5 rounded-xl text-sm uppercase tracking-wider">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="ft-btn-primary px-7 py-3.5 rounded-xl text-sm uppercase tracking-wider">
                            Start Tracking Free
                        </a>
                        <a href="{{ route('login') }}" class="ft-btn-secondary px-7 py-3.5 rounded-xl text-sm font-bold uppercase tracking-wider">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>

            <!-- 3 Cartões de Funcionalidades -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16">
                <div class="ft-card p-6 rounded-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider ft-accent-meals mb-2">01 / Nutrition</p>
                    <h3 class="text-lg font-extrabold uppercase ft-title mb-2">Daily Meals &amp; Macros</h3>
                    <p class="text-sm ft-muted">
                        Record your meals throughout the day and stay on top of your calorie and macronutrient targets.
                    </p>
                </div>

                <div class="ft-card p-6 rounded-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider ft-accent-workouts mb-2">02 / Training</p>
                    <h3 class="text-lg font-extrabold uppercase ft-title mb-2">Workout Logs</h3>
                    <p class="text-sm ft-muted">
                        Organize your exercises, sets, reps, and progression so every gym session counts.
                    </p>
                </div>

                <div class="ft-card p-6 rounded-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider ft-accent-meals mb-2">03 / Insights</p>
                    <h3 class="text-lg font-extrabold uppercase ft-title mb-2">Unified Dashboard</h3>
                    <p class="text-sm ft-muted">
                        View your daily summary at a glance with seamless dark and light mode support.
                    </p>
                </div>
            </div>
        </main>

        <!-- Rodapé -->
        <footer class="w-full max-w-6xl mx-auto px-6 py-6 text-center text-xs ft-muted">
            &copy; {{ date('Y') }} FitTrack. Built for consistent progress.
        </footer>

        <script>
            const FT_WELCOME_THEME_KEY = 'fittrack_theme';

            function updateWelcomeThemeUI(theme) {
                const label = document.getElementById('welcome-theme-label');
                const sunIcon = document.getElementById('welcome-icon-sun');
                const moonIcon = document.getElementById('welcome-icon-moon');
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

            function applyWelcomeTheme(theme) {
                const valid = theme === 'light' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-ft-theme', valid);
                localStorage.setItem(FT_WELCOME_THEME_KEY, valid);
                updateWelcomeThemeUI(valid);
            }

            function toggleWelcomeTheme() {
                const current = document.documentElement.getAttribute('data-ft-theme') || 'dark';
                applyWelcomeTheme(current === 'dark' ? 'light' : 'dark');
            }

            document.addEventListener('DOMContentLoaded', function () {
                const saved = localStorage.getItem(FT_WELCOME_THEME_KEY) || 'dark';
                applyWelcomeTheme(saved);
            });
        </script>
    </body>
</html>