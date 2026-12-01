{{-- Componente base do Laravel Breeze --}}
<x-app-layout>

    {{-- Bloco de cabeçalho (topo da página) --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            {{-- Título da página --}}
            <h2 class="font-extrabold text-xl uppercase tracking-wider ft-title">
                {{ __('FitTrack Hub') }}
            </h2>

            {{-- Lado direito do cabeçalho: data atual --}}
            <div class="flex items-center gap-3">
                {{-- Data formatada pelo Laravel/Carbon --}}
                <span class="text-xs font-mono uppercase tracking-widest px-3 py-1.5 rounded-full ft-badge">
                    {{ now()->format('D, M j') }}
                </span>
            </div>
        </div>
    </x-slot>

    {{-- Contentor principal do dashboard --}}
    <div class="py-12 min-h-screen ft-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- =============================================================== --}}
            {{-- 1. CARTÃO DE BOAS-VINDAS                                        --}}
            {{-- =============================================================== --}}
            <div class="ft-card overflow-hidden shadow-lg rounded-2xl">
                <div class="p-6 sm:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest ft-accent-meals mb-1">
                            Performance &amp; Nutrition
                        </p>

                        {{-- Nome do utilizador autenticado --}}
                        <h3 class="text-2xl sm:text-3xl font-extrabold ft-title tracking-tight">
                            Welcome back, {{ Auth::user()->name }}!
                        </h3>

                        <p class="mt-1 text-sm ft-muted">
                            Choose what you want to manage today in FitTrack.
                        </p>
                    </div>

                    {{-- Indicador de estado --}}
                    <div class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider ft-soft-box ft-title">
                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: var(--ft-accent-meals);"></span>
                        Ready to Train
                    </div>
                </div>
            </div>

            {{-- =============================================================== --}}
            {{-- 2. GRELHA DE OPÇÕES (MEALS E WORKOUTS)                          --}}
            {{-- =============================================================== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- CARTÃO MEALS --}}
                <a href="{{ route('meals.index') }}" class="ft-card ft-card-meals group block p-6 sm:p-7 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            {{-- Ícone de chama/energia --}}
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center ft-soft-box ft-accent-meals">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                                </svg>
                            </span>
                            <h4 class="text-xl font-extrabold uppercase tracking-wide ft-title">
                                Meals
                            </h4>
                        </div>

                        <span class="text-xs font-mono font-bold uppercase tracking-wider px-2.5 py-1 rounded-md ft-soft-box ft-accent-meals">
                            API+Log
                        </span>
                    </div>

                    <p class="text-sm ft-muted leading-relaxed mb-6">
                        Search Foods using the Open Food Facts API, log meals, and track calories and macros.
                    </p>

                    <span class="inline-flex items-center gap-1.5 text-sm font-bold uppercase tracking-wider ft-accent-meals group-hover:translate-x-1 transition-transform">
                        Open Meals <span>→</span>
                    </span>
                </a>

                {{-- CARTÃO WORKOUTS --}}
                <a href="{{ route('workouts.index') }}" class="ft-card ft-card-workouts group block p-6 sm:p-7 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            {{-- Ícone de raio/treino --}}
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center ft-soft-box ft-accent-workouts">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </span>
                            <h4 class="text-xl font-extrabold uppercase tracking-wide ft-title">
                                Workouts
                            </h4>
                        </div>

                        <span class="text-xs font-mono font-bold uppercase tracking-wider px-2.5 py-1 rounded-md ft-soft-box ft-accent-workouts">
                            Training CRUD
                        </span>
                    </div>

                    <p class="text-sm ft-muted leading-relaxed mb-6">
                        Create workouts, manage exercises, sets, reps, weights and personal records (PR).
                    </p>

                    <span class="inline-flex items-center gap-1.5 text-sm font-bold uppercase tracking-wider ft-accent-workouts group-hover:translate-x-1 transition-transform">
                        Open Workouts <span>→</span>
                    </span>
                </a>

            </div>
        </div>
    </div>

</x-app-layout>