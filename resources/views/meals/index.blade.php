{{-- Componente base do Laravel Breeze --}}
<x-app-layout>

    {{-- Cabeçalho da página de Nutrição/Refeições --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-extrabold text-xl uppercase tracking-wider ft-title">
                {{ __('FitTrack - Nutrition Log & API') }}
            </h2>
                {{-- Ícone de Sol (visível em modo escuro) --}}
                <svg id="icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>

                {{-- Ícone de Lua (visível em modo claro) --}}
                <svg id="icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <a href="{{ route('dashboard') }}" class="text-xs sm:text-sm font-bold uppercase tracking-wider ft-muted hover:ft-title underline underline-offset-4 transition">
                    ← Back to Hub
                </a>
                
        </div>
    </x-slot>

    {{-- Estilos específicos para inputs, botões de ação e tabela adaptarem-se ao tema escuro/claro --}}
    <style>
        .ft-input {
            background-color: var(--ft-bg-soft);
            border: 1px solid var(--ft-border);
            color: var(--ft-text-main);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .ft-input:focus {
            outline: none;
            border-color: var(--ft-accent-meals);
            box-shadow: 0 0 0 1px var(--ft-accent-meals);
        }

        .ft-btn-search {
            background-color: var(--ft-accent-meals);
            color: #09090b;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .ft-btn-search:hover {
            opacity: 0.9;
        }

        .ft-btn-add {
            background-color: transparent;
            border: 1px solid var(--ft-accent-meals);
            color: var(--ft-accent-meals);
            font-weight: 700;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .ft-btn-add:hover {
            background-color: var(--ft-accent-meals);
            color: #09090b;
        }

        .ft-table th {
            color: var(--ft-text-muted);
            border-bottom: 1px solid var(--ft-border);
        }

        .ft-table td {
            border-bottom: 1px solid var(--ft-border);
        }
    </style>

    {{-- Contentor principal da página --}}
    <div class="py-12 min-h-screen ft-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- =============================================================== --}}
            {{-- 1. BARRA DE PESQUISA NA API (OPEN FOOD FACTS)                   --}}
            {{-- =============================================================== --}}
            <div class="p-5 sm:p-8 ft-card shadow-lg rounded-2xl">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h3 class="text-lg font-extrabold uppercase tracking-wide ft-title">
                        Food Search (Open Food Facts API)
                    </h3>
                    <span class="text-xs font-mono uppercase tracking-wider px-2.5 py-1 rounded-md ft-badge">
                        Macros / 100g
                    </span>
                </div>

                {{-- Formulário GET para pesquisar alimentos na rota meals.index --}}
                <form method="GET" action="{{ route('meals.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="text"
                        name="query"
                        value="{{ $query ?? '' }}"
                        placeholder="Ex: Rice, Chicken, Oats..."
                        class="ft-input rounded-xl px-4 py-2.5 text-sm flex-1"
                    >
                    <button type="submit" class="ft-btn-search px-6 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                        Search
                    </button>
                </form>

                {{-- Resultados devolvidos pela API --}}
                @if(!empty($products))
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($products as $product)
                            @php
                                // Extrai valores nutricionais de forma segura caso algum campo venha vazio
                                $nutrients = $product['nutriments'] ?? [];
                                $name = $product['product_name'] ?? 'Product without name';
                                $kcal = $nutrients['energy-kcal_100g'] ?? $nutrients['energy-kcal'] ?? 0;
                                $proteins = $nutrients['proteins_100g'] ?? 0;
                                $carbs = $nutrients['carbohydrates_100g'] ?? 0;
                                $fats = $nutrients['fat_100g'] ?? 0;
                                $sodium = $nutrients['sodium_100g'] ?? 0;
                            @endphp

                            {{-- Cartão individual de cada produto encontrado --}}
                            <div class="ft-soft-box p-4 rounded-xl flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-base ft-title mb-1">{{ $name }}</h4>
                                    <p class="text-sm font-semibold ft-accent-meals mb-1">
                                        Calories (100g): {{ $kcal }} kcal
                                    </p>
                                    <p class="text-xs ft-muted font-mono">
                                        P: {{ $proteins }}g | C: {{ $carbs }}g | F: {{ $fats }}g | Sodium: {{ $sodium }}g
                                    </p>
                                </div>

                                {{-- Formulário POST para guardar a refeição no registo do utilizador --}}
                                <form method="POST" action="{{ route('meals.store') }}" class="mt-4">
                                    @csrf
                                    <input type="hidden" name="food_name" value="{{ $name }}">
                                    <input type="hidden" name="calories" value="{{ $kcal }}">
                                    <input type="hidden" name="protein" value="{{ $proteins }}">
                                    <input type="hidden" name="carbs" value="{{ $carbs }}">
                                    <input type="hidden" name="fats" value="{{ $fats }}">
                                    <input type="hidden" name="sodium" value="{{ $sodium }}">
                                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">

                                    <button type="submit" class="ft-btn-add px-4 py-2 rounded-lg text-xs uppercase tracking-wider cursor-pointer">
                                        + Add to my log
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @elseif(isset($query) && $query !== '')
                    <p class="mt-4 text-sm ft-muted">No product found for "{{ $query }}".</p>
                @endif
            </div>

            {{-- =============================================================== --}}
            {{-- 2. LISTAGEM DAS REFEIÇÕES GUARDADAS (READ & DELETE)              --}}
            {{-- =============================================================== --}}
            <div class="p-5 sm:p-8 ft-card shadow-lg rounded-2xl">
                <h3 class="text-lg font-extrabold uppercase tracking-wide ft-title mb-4">
                    My Meal Log
                </h3>

                @if($userMeals->isEmpty())
                    <p class="text-sm ft-muted">You haven't logged any meal yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full ft-table text-left">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Food</th>
                                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Calories</th>
                                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Protein</th>
                                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Date</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($userMeals as $meal)
                                    <tr>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm font-semibold ft-title">
                                            {{ $meal->food_name }}
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm ft-accent-meals font-mono">
                                            {{ $meal->calories }} kcal
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm ft-muted font-mono">
                                            {{ $meal->protein }}g
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm ft-muted">
                                            {{ $meal->date }}
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-right text-sm font-medium">
                                            {{-- Formulário DELETE para remover uma refeição guardada --}}
                                            <form method="POST" action="{{ route('meals.destroy', $meal->id) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-400 font-semibold text-xs uppercase tracking-wider cursor-pointer">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>