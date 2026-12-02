{{-- Componente base do Laravel Breeze --}}
<x-app-layout>

    {{-- Cabeçalho da página de Treinos (Workouts) --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-extrabold text-xl uppercase tracking-wider ft-title">
                {{ __('FitTrack - Workouts') }}
            </h2>

            {{-- Ações à direita: link para voltar ao Hub --}}
            <div class="flex items-center gap-3">
                {{-- Ícone de Sol (visível em modo escuro) --}}
                <svg id="icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>

                {{-- Ícone de Lua (visível em modo claro) --}}
                <svg id="icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>

                <a href="{{ route('dashboard') }}" class="text-xs sm:text-sm font-bold uppercase tracking-wider ft-muted hover:ft-title underline underline-offset-4 transition">
                    ← Back to Hub
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Estilos específicos para inputs, selects, botões de treino e tabelas acompanharem o tema --}}
    <style>
        .ft-w-input,
        .ft-w-select {
            background-color: var(--ft-bg-soft);
            border: 1px solid var(--ft-border);
            color: var(--ft-text-main);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .ft-w-input:focus,
        .ft-w-select:focus {
            outline: none;
            border-color: var(--ft-accent-workouts);
            box-shadow: 0 0 0 1px var(--ft-accent-workouts);
        }

        .ft-w-input[type="date"] {
            color-scheme: dark;
        }

        .ft-btn-workout {
            background-color: var(--ft-accent-workouts);
            color: #09090b;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: opacity 0.2s ease;
        }

        .ft-btn-workout:hover {
            opacity: 0.9;
        }

        .ft-set-pill {
            background-color: var(--ft-bg-soft);
            border: 1px solid var(--ft-border);
            color: var(--ft-text-main);
        }

        .ft-w-table th {
            color: var(--ft-text-muted);
            border-bottom: 1px solid var(--ft-border);
        }

        .ft-w-table td {
            border-bottom: 1px solid var(--ft-border);
        }
    </style>

    {{-- Contentor principal da página --}}
    <div class="py-12 min-h-screen ft-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Mensagem de sucesso após criar/apagar/atualizar --}}
            @if(session('success'))
                <div class="p-4 rounded-xl text-sm font-semibold border" style="background-color: rgba(52, 211, 153, 0.12); border-color: var(--ft-accent-workouts); color: var(--ft-accent-workouts);">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Mensagens de validação caso falte algum campo obrigatório --}}
            @if($errors->any())
                <div class="p-4 bg-red-500/10 border border-red-500/40 text-red-400 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ADICIONAR: Resumo pós-treino (carga total, horas/duração e novos PRs) --}}
            @if(!empty($workoutSummary))
                <div class="bg-[#121212] text-neutral-100 shadow-md sm:rounded-lg p-6 border border-neutral-800 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">
                                Workout Completed
                            </span>
                            <h3 class="text-2xl font-bold text-neutral-100 mt-1">
                                #{{ $workoutSummary['workout_number'] }} — {{ $workoutSummary['title'] }}
                            </h3>
                            <p class="text-sm text-neutral-400 mt-0.5">
                                {{ $workoutSummary['started_time'] }} – {{ $workoutSummary['ended_time'] }}
                                ({{ $workoutSummary['duration_formatted'] }})
                            </p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-500/20 text-emerald-300">
                            Session Summary
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-lg bg-neutral-900 border border-neutral-800 text-neutral-100">
                            <p class="text-xs text-neutral-400">Total Volume Lifted</p>
                            <p class="text-2xl font-bold text-neutral-100 mt-1">
                                {{ number_format($workoutSummary['total_volume'], 1) }} kg
                            </p>
                        </div>

                        <div class="p-4 rounded-lg bg-neutral-900 border border-neutral-800 text-neutral-100">
                            <p class="text-xs text-neutral-400">New Personal Records (PRs)</p>
                            @if(!empty($workoutSummary['new_prs']))
                                <ul class="mt-2 space-y-1 text-sm">
                                    @foreach($workoutSummary['new_prs'] as $pr)
                                        <li class="text-amber-300 font-semibold">
                                            {{ $pr['exercise'] }}: {{ $pr['new_pr'] }} kg
                                            <span class="text-xs text-neutral-400 font-normal">(prev: {{ $pr['prev_pr'] }} kg)</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-neutral-300 mt-2">No new PRs beat this session — keep pushing!</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- ALTERAR: Se não houver treino ativo, mostra Start New Workout; se houver, mostra o Active Workout --}}
            @if(!$activeWorkout)
                <div class="bg-[#121212] border border-neutral-800 shadow-sm sm:rounded-lg p-6 text-neutral-100">
                    <h3 class="text-lg font-bold text-neutral-100 mb-1">Start New Workout</h3>
                    <p class="text-xs text-neutral-400 mb-4">Workout number and start time are assigned automatically.</p>

                    <form method="POST" action="{{ route('workouts.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @csrf
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-neutral-300 mb-1">Workout Title (optional)</label>
                            <input type="text" name="title" placeholder="e.g. Pull Day / Upper Body (leave blank for auto #)"
                                   class="w-full ft-w-input rounded-xl px-3.5 py-2 shadow-sm placeholder-neutral-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-neutral-300 mb-1">Date</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                                   class="w-full ft-w-input rounded-xl px-3.5 py-2 shadow-sm">
                        </div>
                        <div class="md:col-span-3 flex justify-end">
                            <button type="submit" class="ft-btn-workout px-5 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                                Start Workout
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-[#121212] shadow-sm sm:rounded-lg p-6 space-y-5 border border-neutral-800 text-neutral-100">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-800 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-500/20 text-emerald-300">
                                    ACTIVE
                                </span>
                                <span class="text-xs font-semibold text-neutral-400">
                                    #{{ $activeWorkout->workout_number ?? '' }}
                                </span>
                            </div>
                            <h4 class="text-xl font-bold text-neutral-100 mt-1">
                                {{ $activeWorkout->title }}
                            </h4>
                            <p class="text-sm text-neutral-400">
                                Date: {{ \Carbon\Carbon::parse($activeWorkout->date)->format('Y-m-d') }}
                                • Started: {{ \Carbon\Carbon::parse($activeWorkout->started_at ?? $activeWorkout->created_at)->format('H:i') }}
                                {{-- ADICIONAR: cronómetro ao vivo --}}
                                • Elapsed: <span id="active-workout-timer" class="font-mono font-semibold text-emerald-400">00:00</span>
                            </p>
                        </div>

                        {{-- ADICIONAR: botões Finish Workout e Cancel --}}
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('workouts.finish', $activeWorkout) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-md shadow-sm cursor-pointer">
                                    Finish Workout
                                </button>
                            </form>

                            <form method="POST" action="{{ route('workouts.cancel', $activeWorkout) }}"
                                  onsubmit="return confirm('Discard this active workout?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-2 bg-neutral-900 hover:bg-red-950/60 text-neutral-300 hover:text-red-300 text-sm font-medium rounded-md border border-neutral-700 cursor-pointer">
                                    Cancel
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Add Exercise with Dynamic Sets Form -->
                    <form method="POST" action="{{ route('workouts.exercises.store', $activeWorkout) }}"
                          class="space-y-4 bg-neutral-900/80 p-4 rounded-lg border border-neutral-800">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-400 mb-1">
                                    Preset Exercise (optional)
                                </label>
                                <select id="catalog-{{ $activeWorkout->id }}"
                                        name="catalog_id"
                                        onchange="onCatalogChange({{ $activeWorkout->id }})"
                                        class="w-full text-sm ft-w-select rounded-xl px-3.5 py-2 shadow-sm">
                                    <option value="">-- Select from preset library --</option>
                                    @foreach($catalogExercises as $item)
                                        <option value="{{ $item->id }}"
                                                data-name="{{ $item->name }}"
                                                data-muscle="{{ $item->muscle_group }}"
                                                data-media="{{ $item->media_url }}">
                                            {{ $item->name }} ({{ $item->muscle_group ?? 'General' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-400 mb-1">
                                    Exercise Name
                                </label>
                                <input id="name-{{ $activeWorkout->id }}"
                                       type="text"
                                       name="name"
                                       oninput="onNameChange({{ $activeWorkout->id }})"
                                       placeholder="Leave blank if preset selected"
                                       class="w-full text-sm ft-w-input rounded-xl px-3.5 py-2 placeholder-neutral-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-neutral-300 mb-1">Muscle Group</label>
                                <input id="muscle-{{ $activeWorkout->id }}"
                                       type="text"
                                       name="muscle_group"
                                       placeholder="e.g. Back, Chest, Quads"
                                       class="w-full text-sm ft-w-input rounded-xl px-3.5 py-2 placeholder-neutral-500">
                            </div>
                        </div>

                        {{-- Memória do último peso/PR + pré-visualização visual --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                            <div id="memory-box-{{ $activeWorkout->id }}"
                                 class="md:col-span-2 text-xs text-neutral-300 bg-neutral-950 border border-neutral-800 rounded-md p-3">
                                Select a preset or type an exercise name to see your previous weight &amp; PR memory.
                            </div>

                            <div id="preview-box-{{ $activeWorkout->id }}"
                                 class="flex items-center justify-end gap-3 min-h-[56px]">
                                <span class="text-xs text-neutral-400">No visual preview</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-neutral-300 mb-1">PR Target / Record (kg)</label>
                                <input id="pr-{{ $activeWorkout->id }}"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       name="pr"
                                       placeholder="Optional (auto-updated with max set weight)"
                                       class="w-full text-sm ft-w-input rounded-xl px-3.5 py-2 placeholder-neutral-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-neutral-300 mb-1">Photo / Video URL (optional)</label>
                                <input id="media-{{ $activeWorkout->id }}"
                                       type="text"
                                       name="media_url"
                                       oninput="updatePreview({{ $activeWorkout->id }})"
                                       placeholder="https://..."
                                       class="w-full text-sm ft-w-input rounded-xl px-3.5 py-2 placeholder-neutral-500">
                            </div>
                        </div>

                        <!-- Dynamic Sets List -->
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="block text-xs font-extrabold uppercase tracking-wider text-neutral-200">
                                    Sets (Individual Reps &amp; Weight per Set)
                                </label>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            onclick="removeLastSet({{ $activeWorkout->id }})"
                                            class="px-2.5 py-1 text-xs bg-neutral-950 border border-neutral-700 rounded-md text-neutral-300 hover:bg-neutral-800 cursor-pointer">
                                        - Remove Set
                                    </button>
                                    <button type="button"
                                            onclick="addSetRow({{ $activeWorkout->id }})"
                                            class="px-2.5 py-1 text-xs bg-neutral-800 text-neutral-100 border border-neutral-700 rounded-md hover:bg-neutral-700 cursor-pointer">
                                        + Add Set
                                    </button>
                                </div>
                            </div>

                            <div id="sets-container-{{ $activeWorkout->id }}" class="space-y-2">
                                <div class="grid grid-cols-12 gap-2 items-center set-row" data-set-index="0">
                                    <div class="col-span-2 text-xs font-mono font-bold text-neutral-400 set-label">Set 1</div>
                                    <div class="col-span-5">
                                        <input type="number" name="sets[0][reps]" min="1" value="10" required
                                               placeholder="Reps"
                                               class="w-full text-sm ft-w-input rounded-xl px-3 py-2">
                                    </div>
                                    <div class="col-span-5">
                                        <input type="number" step="0.01" min="0" name="sets[0][weight]" value="0" required
                                               placeholder="Weight (kg)"
                                               class="w-full text-sm ft-w-input rounded-xl px-3 py-2 set-weight-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="ft-btn-workout px-5 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                                + Add Exercise with Sets
                            </button>
                        </div>
                    </form>

                    <!-- Exercises & Sets Table -->
                    @if($activeWorkout->exercises->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full ft-w-table text-sm text-left">
                                <thead>
                                    <tr class="text-xs font-bold uppercase tracking-wider">
                                        <th class="py-2.5 pr-4">Exercise</th>
                                        <th class="py-2.5 px-4">Muscle</th>
                                        <th class="py-2.5 px-4">Sets Breakdown</th>
                                        <th class="py-2.5 px-4">PR</th>
                                        <th class="py-2.5 px-4">Visual</th>
                                        <th class="py-2.5 pl-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-800">
                                    @foreach($activeWorkout->exercises as $exercise)
                                        <tr>
                                            <td class="py-3 pr-4 font-bold text-neutral-100">{{ $exercise->name }}</td>
                                            <td class="py-3 px-4 text-neutral-400">{{ $exercise->muscle_group ?? '-' }}</td>
                                            <td class="py-3 px-4">
                                                @if($exercise->exerciseSets->isNotEmpty())
                                                    <div class="flex flex-wrap gap-1.5">
                                                        @foreach($exercise->exerciseSets as $s)
                                                            <span class="px-2.5 py-1 text-xs font-mono ft-set-pill rounded-lg">
                                                                S{{ $s->set_number }}: {{ $s->weight + 0 }}kg × {{ $s->reps }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-neutral-400">{{ $exercise->sets }} × {{ $exercise->reps }} ({{ $exercise->weight }} kg)</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 font-mono font-bold text-emerald-400">
                                                {{ $exercise->pr ? ($exercise->pr + 0) . ' kg' : '-' }}
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($exercise->media_url)
                                                    <a href="{{ $exercise->media_url }}" target="_blank" rel="noopener noreferrer"
                                                       class="text-emerald-400 underline underline-offset-2 font-semibold">
                                                        View Media
                                                    </a>
                                                @else
                                                    <span class="text-neutral-500">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3 pl-4 text-right">
                                                <form method="POST" action="{{ route('exercises.destroy', $exercise) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-300 font-semibold text-xs uppercase tracking-wider cursor-pointer">
                                                        Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-sm text-neutral-400">No exercises added to this active workout yet.</p>
                    @endif
                </div>
            @endif

            {{-- ALTERAR: Histórico de treinos concluídos ($completedWorkouts) --}}
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-neutral-100">Completed Workouts History</h3>

                @forelse($completedWorkouts as $workout)
                    @php
                        $workoutVolume = $workout->exercises->sum(function ($ex) {
                            if ($ex->exerciseSets->isNotEmpty()) {
                                return $ex->exerciseSets->sum(fn ($s) => $s->weight * $s->reps);
                            }
                            return ($ex->weight ?? 0) * ($ex->reps ?? 0) * ($ex->sets ?? 1);
                        });

                        $durationFormatted = null;
                        if (!is_null($workout->duration_seconds)) {
                            $totalSec = max(0, (int) $workout->duration_seconds);
                            $hrs = intdiv($totalSec, 3600);
                            $mins = intdiv($totalSec % 3600, 60);
                            $secs = $totalSec % 60;
                            $durationFormatted = $hrs > 0 ? "{$hrs}h {$mins}m {$secs}s" : "{$mins}m {$secs}s";
                        } elseif ($workout->started_at && $workout->ended_at) {
                            $start = \Carbon\Carbon::parse($workout->started_at);
                            $end = \Carbon\Carbon::parse($workout->ended_at);
                            $totalSec = max(0, $start->diffInSeconds($end, false));
                            $hrs = intdiv($totalSec, 3600);
                            $mins = intdiv($totalSec % 3600, 60);
                            $secs = $totalSec % 60;
                            $durationFormatted = $hrs > 0 ? "{$hrs}h {$mins}m {$secs}s" : "{$mins}m {$secs}s";
                        }
                    @endphp
                    <div class="bg-[#121212] border border-neutral-800 shadow-sm sm:rounded-lg p-6 space-y-4 text-neutral-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-800 pb-3">
                            <div>
                                <h4 class="text-xl font-bold text-neutral-100">
                                    @if($workout->workout_number)
                                        #{{ $workout->workout_number }} —
                                    @endif
                                    {{ $workout->title }}
                                </h4>
                                <p class="text-sm text-neutral-400">
                                    Date: {{ \Carbon\Carbon::parse($workout->date)->format('Y-m-d') }}
                                    @if($workout->started_at && $workout->ended_at)
                                        • {{ $workout->started_at->format('H:i') }} – {{ $workout->ended_at->format('H:i') }}
                                    @endif
                                    @if($durationFormatted)
                                        ({{ $durationFormatted }})
                                    @endif
                                    • Total Volume: <strong class="text-neutral-200">{{ number_format($workoutVolume, 1) }} kg</strong>
                                </p>
                            </div>

                            <form method="POST" action="{{ route('workouts.destroy', $workout) }}" onsubmit="return confirm('Are you sure that you want to delete this workout? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-400 hover:text-red-300 font-medium cursor-pointer">
                                    Delete Workout
                                </button>
                            </form>
                        </div>

                        @if($workout->exercises->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-neutral-800 text-sm">
                                    <thead>
                                        <tr class="text-left text-xs font-medium text-neutral-400 uppercase">
                                            <th class="py-2 pr-4">Exercise</th>
                                            <th class="py-2 px-4">Muscle</th>
                                            <th class="py-2 px-4">Sets Breakdown</th>
                                            <th class="py-2 px-4">PR</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-800">
                                        @foreach($workout->exercises as $exercise)
                                            <tr>
                                                <td class="py-3 pr-4 font-medium text-neutral-100">{{ $exercise->name }}</td>
                                                <td class="py-3 px-4 text-neutral-400">{{ $exercise->muscle_group ?? '-' }}</td>
                                                <td class="py-3 px-4 text-neutral-300">
                                                    @if($exercise->exerciseSets->isNotEmpty())
                                                        <div class="flex flex-wrap gap-1.5">
                                                            @foreach($exercise->exerciseSets as $s)
                                                                <span class="px-2 py-0.5 text-xs bg-neutral-900 text-neutral-200 rounded border border-neutral-700">
                                                                    S{{ $s->set_number }}: {{ $s->weight + 0 }}kg × {{ $s->reps }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        {{ $exercise->sets }} × {{ $exercise->reps }} ({{ $exercise->weight }} kg)
                                                    @endif
                                                </td>
                                                <td class="py-3 px-4 text-neutral-300">
                                                    {{ $exercise->pr ? ($exercise->pr + 0) . ' kg' : '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-neutral-400">No exercises logged in this workout.</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-[#121212] border border-neutral-800 shadow-sm sm:rounded-lg p-6 text-sm text-neutral-400">
                        No completed workouts yet. Start a workout above and finish it to build your history!
                    </div>
                @endforelse
            </div>

        </div>
    </div>
    
    {{-- ===================================================================== --}}
    {{-- LÓGICA JAVASCRIPT (HISTÓRICO DE PESOS/PR, PRÉ-VISUALIZAÇÃO E SÉRIES)  --}}
    {{-- ===================================================================== --}}
    <script>
        // Dados passados do Controller Laravel para JS
        const EXERCISE_HISTORY = @json($exerciseHistory);

        // ADICIONAR: cronómetro ao vivo quando existe treino ativo
        @if($activeWorkout)
            (function () {
                const startMs = {{ ($activeWorkout->started_at ?? $activeWorkout->created_at)->timestamp }} * 1000;
                const el = document.getElementById('active-workout-timer');

                function tick() {
                    if (!el) return;
                    const diffSec = Math.max(0, Math.floor((Date.now() - startMs) / 1000));
                    const hrs = Math.floor(diffSec / 3600);
                    const mins = Math.floor((diffSec % 3600) / 60);
                    const secs = diffSec % 60;
                    el.textContent = hrs > 0
                        ? `${String(hrs).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`
                        : `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                }

                tick();
                setInterval(tick, 1000);
            })();
        @endif

        function getHistoryForName(name) {
            if (!name) return null;
            const key = name.trim().toLowerCase();
            return EXERCISE_HISTORY[key] || null;
        }

        function updateMemoryAndPreview(workoutId, autoFillWeights = false) {
            const nameInput = document.getElementById(`name-${workoutId}`);
            const memoryBox = document.getElementById(`memory-box-${workoutId}`);
            const history = getHistoryForName(nameInput.value);

            if (history) {
                const lastW = history.last_weight !== null ? `${history.last_weight} kg` : 'N/A';
                const bestPr = history.best_pr !== null ? `${history.best_pr} kg` : 'N/A';
                memoryBox.innerHTML = `<span class="font-bold ft-accent-workouts">Previous session memory:</span> Last weight: <strong>${lastW}</strong> · Best PR: <strong>${bestPr}</strong>`;

                if (autoFillWeights && history.last_weight !== null) {
                    const weightInputs = document.querySelectorAll(`#sets-container-${workoutId} .set-weight-input`);
                    weightInputs.forEach(inp => {
                        inp.value = history.last_weight;
                    });
                }
            } else {
                memoryBox.innerHTML = `No previous log found for this exercise yet. Your weights &amp; PR will be saved automatically.`;
            }

            updatePreview(workoutId);
        }

        function updatePreview(workoutId) {
            const mediaInput = document.getElementById(`media-${workoutId}`);
            const previewBox = document.getElementById(`preview-box-${workoutId}`);
            const url = (mediaInput.value || '').trim();

            if (!url) {
                previewBox.innerHTML = `<span class="text-xs ft-muted">No visual preview</span>`;
                return;
            }

            const isImage = /\.(png|jpe?g|gif|webp)(\?.*)?$/i.test(url) || url.includes('upload.wikimedia.org');

            if (isImage) {
                previewBox.innerHTML = `
                    <img src="${url}" alt="Exercise preview"
                         class="h-14 w-14 object-contain rounded-lg ft-soft-box p-1"
                         onerror="this.style.display='none'">
                    <a href="${url}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold ft-accent-workouts underline">Open full</a>
                `;
            } else {
                previewBox.innerHTML = `
                    <a href="${url}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold ft-accent-workouts underline">
                        View exercise demo link ↗
                    </a>
                `;
            }
        }

        function onCatalogChange(workoutId) {
            const select = document.getElementById(`catalog-${workoutId}`);
            const opt = select.options[select.selectedIndex];
            const nameInput = document.getElementById(`name-${workoutId}`);
            const muscleInput = document.getElementById(`muscle-${workoutId}`);
            const mediaInput = document.getElementById(`media-${workoutId}`);

            if (opt && opt.value) {
                nameInput.value = opt.getAttribute('data-name') || '';
                muscleInput.value = opt.getAttribute('data-muscle') || '';
                mediaInput.value = opt.getAttribute('data-media') || '';
                updateMemoryAndPreview(workoutId, true);
            } else {
                updateMemoryAndPreview(workoutId, false);
            }
        }

        function onNameChange(workoutId) {
            updateMemoryAndPreview(workoutId, false);
        }

        function reindexSets(workoutId) {
            const container = document.getElementById(`sets-container-${workoutId}`);
            const rows = container.querySelectorAll('.set-row');
            rows.forEach((row, idx) => {
                row.setAttribute('data-set-index', idx);
                const label = row.querySelector('.set-label');
                if (label) label.textContent = `Set ${idx + 1}`;

                const inputs = row.querySelectorAll('input');
                if (inputs[0]) inputs[0].name = `sets[${idx}][reps]`;
                if (inputs[1]) inputs[1].name = `sets[${idx}][weight]`;
            });
        }

        function addSetRow(workoutId) {
            const container = document.getElementById(`sets-container-${workoutId}`);
            const rows = container.querySelectorAll('.set-row');
            const newIndex = rows.length;

            let lastReps = 10;
            let lastWeight = 0;

            if (rows.length > 0) {
                const prevRow = rows[rows.length - 1];
                const prevInputs = prevRow.querySelectorAll('input');
                if (prevInputs[0] && prevInputs[0].value !== '') lastReps = prevInputs[0].value;
                if (prevInputs[1] && prevInputs[1].value !== '') lastWeight = prevInputs[1].value;
            }

            const div = document.createElement('div');
            div.className = 'grid grid-cols-12 gap-2 items-center set-row';
            div.setAttribute('data-set-index', newIndex);
            div.innerHTML = `
                <div class="col-span-2 text-xs font-mono font-bold ft-muted set-label">Set ${newIndex + 1}</div>
                <div class="col-span-5">
                    <input type="number" name="sets[${newIndex}][reps]" min="1" value="${lastReps}" required
                           placeholder="Reps"
                           class="w-full text-sm ft-w-input rounded-xl px-3 py-2">
                </div>
                <div class="col-span-5">
                    <input type="number" step="0.01" min="0" name="sets[${newIndex}][weight]" value="${lastWeight}" required
                           placeholder="Weight (kg)"
                           class="w-full text-sm ft-w-input rounded-xl px-3 py-2 set-weight-input">
                </div>
            `;

            container.appendChild(div);
            reindexSets(workoutId);
        }

        function removeLastSet(workoutId) {
            const container = document.getElementById(`sets-container-${workoutId}`);
            const rows = container.querySelectorAll('.set-row');
            if (rows.length > 1) {
                rows[rows.length - 1].remove();
                reindexSets(workoutId);
            }
        }
    </script>
</x-app-layout>