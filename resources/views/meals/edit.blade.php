<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-extrabold text-xl uppercase tracking-wider ft-title">
                Edit Meal Entry
            </h2>
            <a href="{{ route('meals.index', ['date' => $meal->date]) }}"
               class="text-xs sm:text-sm font-bold uppercase tracking-wider ft-muted hover:ft-title underline underline-offset-4 transition">
                ← Back to Nutrition
            </a>
        </div>
    </x-slot>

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

        .ft-btn-save {
            background-color: var(--ft-accent-meals);
            color: #09090b;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: opacity 0.2s ease;
        }

        .ft-btn-save:hover {
            opacity: 0.9;
        }
    </style>

    <div class="py-12 min-h-screen ft-page">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="p-6 sm:p-8 ft-card shadow-lg rounded-2xl">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-500/10 border border-red-500/40 text-red-400 rounded-xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('meals.update', $meal->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Meal</label>
                            <select name="meal_type" required class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm">
                                <option value="breakfast" @selected(old('meal_type', $meal->meal_type) === 'breakfast')>Breakfast</option>
                                <option value="lunch" @selected(old('meal_type', $meal->meal_type) === 'lunch')>Lunch</option>
                                <option value="snack" @selected(old('meal_type', $meal->meal_type) === 'snack')>Snack</option>
                                <option value="dinner" @selected(old('meal_type', $meal->meal_type) === 'dinner')>Dinner</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Date</label>
                            <input type="date" name="date" value="{{ old('date', $meal->date) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Food Name</label>
                            <input type="text" name="food_name" value="{{ old('food_name', $meal->food_name) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Quantity (g)</label>
                            <input type="number" name="quantity_g" value="{{ old('quantity_g', $meal->quantity_g ?? 100) }}" min="1" step="0.1" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Calories (kcal)</label>
                            <input type="number" step="0.1" min="0" name="calories" value="{{ old('calories', $meal->calories) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Protein (g)</label>
                            <input type="number" step="0.1" min="0" name="protein" value="{{ old('protein', $meal->protein) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Carbs (g)</label>
                            <input type="number" step="0.1" min="0" name="carbs" value="{{ old('carbs', $meal->carbs) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider ft-muted mb-1">Fats (g)</label>
                            <input type="number" step="0.1" min="0" name="fats" value="{{ old('fats', $meal->fats) }}" required
                                   class="ft-input w-full rounded-xl px-3.5 py-2.5 text-sm font-mono">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <a href="{{ route('meals.index', ['date' => $meal->date]) }}"
                           class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider ft-muted hover:ft-title">
                            Cancel
                        </a>
                        <button type="submit" class="ft-btn-save px-6 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>