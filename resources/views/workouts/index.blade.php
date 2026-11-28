<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('FitTrack - Workouts') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                ← Back to Hub
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-100 text-red-800 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Create New Workout -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Create New Workout</h3>

                <form method="POST" action="{{ route('workouts.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Workout Title</label>
                        <input type="text" name="title" placeholder="e.g. Pull Day / Upper Body" required
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Workout # (optional)</label>
                        <input type="number" name="workout_number" min="1" placeholder="1"
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="md:col-span-4 flex justify-end">
                        <x-primary-button>Create Workout</x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Workouts List -->
            @forelse($workouts as $workout)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3">
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">
                                @if($workout->workout_number)
                                    #{{ $workout->workout_number }} —
                                @endif
                                {{ $workout->title }}
                            </h4>
                            <p class="text-sm text-gray-500">Date: {{ $workout->date }}</p>
                        </div>

                        <form method="POST" action="{{ route('workouts.destroy', $workout) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">
                                Delete Workout
                            </button>
                        </form>
                    </div>

                    <!-- Add Exercise with Dynamic Sets Form -->
                    <form method="POST" action="{{ route('workouts.exercises.store', $workout) }}"
                          class="space-y-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    Preset Exercise (optional if typing custom name)
                                </label>
                                <select id="catalog-{{ $workout->id }}"
                                        name="catalog_id"
                                        onchange="onCatalogChange({{ $workout->id }})"
                                        class="w-full text-sm border-gray-300 rounded-md shadow-sm">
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
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    Exercise Name (auto-filled from preset if blank)
                                </label>
                                <input id="name-{{ $workout->id }}"
                                       type="text"
                                       name="name"
                                       oninput="onNameChange({{ $workout->id }})"
                                       placeholder="Leave blank if preset selected"
                                       class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Muscle Group</label>
                                <input id="muscle-{{ $workout->id }}"
                                       type="text"
                                       name="muscle_group"
                                       placeholder="e.g. Back, Chest, Quads"
                                       class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>

                        <!-- Visual Preview + Last Weight Memory Banner -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                            <div id="memory-box-{{ $workout->id }}"
                                 class="md:col-span-2 text-xs text-gray-700 bg-white border border-gray-200 rounded-md p-3">
                                Select a preset or type an exercise name to see your previous weight &amp; PR memory.
                            </div>

                            <div id="preview-box-{{ $workout->id }}"
                                 class="flex items-center justify-end gap-3 min-h-[56px]">
                                <span class="text-xs text-gray-400">No visual preview</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">PR Target / Record (kg)</label>
                                <input id="pr-{{ $workout->id }}"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       name="pr"
                                       placeholder="Optional (auto-updated with max set weight)"
                                       class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Photo / Video URL (optional)</label>
                                <input id="media-{{ $workout->id }}"
                                       type="text"
                                       name="media_url"
                                       oninput="updatePreview({{ $workout->id }})"
                                       placeholder="https://..."
                                       class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>

                        <!-- Dynamic Sets List (each set has its own Reps & Weight) -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-gray-800 uppercase tracking-wider">
                                    Sets (Individual Reps &amp; Weight per Set)
                                </label>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            onclick="removeLastSet({{ $workout->id }})"
                                            class="px-2.5 py-1 text-xs bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">
                                        - Remove Set
                                    </button>
                                    <button type="button"
                                            onclick="addSetRow({{ $workout->id }})"
                                            class="px-2.5 py-1 text-xs bg-gray-800 text-white rounded-md hover:bg-gray-700">
                                        + Add Set
                                    </button>
                                </div>
                            </div>

                            <div id="sets-container-{{ $workout->id }}" class="space-y-2">
                                <div class="grid grid-cols-12 gap-2 items-center set-row" data-set-index="0">
                                    <div class="col-span-2 text-xs font-semibold text-gray-600 set-label">Set 1</div>
                                    <div class="col-span-5">
                                        <input type="number" name="sets[0][reps]" min="1" value="10" required
                                               placeholder="Reps"
                                               class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                                    </div>
                                    <div class="col-span-5">
                                        <input type="number" step="0.01" min="0" name="sets[0][weight]" value="0" required
                                               placeholder="Weight (kg)"
                                               class="w-full text-sm border-gray-300 rounded-md shadow-sm set-weight-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <x-primary-button type="submit">
                                + Add Exercise with Sets
                            </x-primary-button>
                        </div>
                    </form>

                    <!-- Exercises & Sets Table -->
                    @if($workout->exercises->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                        <th class="py-2 pr-4">Exercise</th>
                                        <th class="py-2 px-4">Muscle</th>
                                        <th class="py-2 px-4">Sets Breakdown</th>
                                        <th class="py-2 px-4">PR</th>
                                        <th class="py-2 px-4">Visual</th>
                                        <th class="py-2 pl-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($workout->exercises as $exercise)
                                        <tr>
                                            <td class="py-3 pr-4 font-medium text-gray-900">{{ $exercise->name }}</td>
                                            <td class="py-3 px-4 text-gray-600">{{ $exercise->muscle_group ?? '-' }}</td>
                                            <td class="py-3 px-4 text-gray-700">
                                                @if($exercise->exerciseSets->isNotEmpty())
                                                    <div class="flex flex-wrap gap-1.5">
                                                        @foreach($exercise->exerciseSets as $s)
                                                            <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-800 rounded border border-gray-200">
                                                                S{{ $s->set_number }}: {{ $s->weight + 0 }}kg × {{ $s->reps }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    {{ $exercise->sets }} × {{ $exercise->reps }} ({{ $exercise->weight }} kg)
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-gray-700">
                                                {{ $exercise->pr ? ($exercise->pr + 0) . ' kg' : '-' }}
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($exercise->media_url)
                                                    <a href="{{ $exercise->media_url }}" target="_blank" rel="noopener noreferrer"
                                                       class="text-indigo-600 hover:underline">
                                                        View Media
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3 pl-4 text-right">
                                                <form method="POST" action="{{ route('exercises.destroy', $exercise) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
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
                        <p class="text-sm text-gray-500">No exercises added to this workout yet.</p>
                    @endif
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-500">
                    No workouts logged yet. Create your first workout above!
                </div>
            @endforelse

        </div>
    </div>

    <script>
        const EXERCISE_HISTORY = @json($exerciseHistory);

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
                memoryBox.innerHTML = `<span class="font-semibold text-indigo-700">Previous session memory:</span> Last weight: <strong>${lastW}</strong> · Best PR: <strong>${bestPr}</strong>`;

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
                previewBox.innerHTML = `<span class="text-xs text-gray-400">No visual preview</span>`;
                return;
            }

            const isImage = /\.(png|jpe?g|gif|webp)(\?.*)?$/i.test(url) || url.includes('upload.wikimedia.org');

            if (isImage) {
                previewBox.innerHTML = `
                    <img src="${url}" alt="Exercise preview"
                         class="h-14 w-14 object-contain rounded border border-gray-200 bg-white p-1"
                         onerror="this.style.display='none'">
                    <a href="${url}" target="_blank" rel="noopener noreferrer" class="text-xs text-indigo-600 hover:underline">Open full</a>
                `;
            } else {
                previewBox.innerHTML = `
                    <a href="${url}" target="_blank" rel="noopener noreferrer" class="text-xs text-indigo-600 hover:underline">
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
                <div class="col-span-2 text-xs font-semibold text-gray-600 set-label">Set ${newIndex + 1}</div>
                <div class="col-span-5">
                    <input type="number" name="sets[${newIndex}][reps]" min="1" value="${lastReps}" required
                           placeholder="Reps"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="col-span-5">
                    <input type="number" step="0.01" min="0" name="sets[${newIndex}][weight]" value="${lastWeight}" required
                           placeholder="Weight (kg)"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm set-weight-input">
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