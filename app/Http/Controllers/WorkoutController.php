<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\Exercise;
use App\Models\ExerciseCatalog;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id();

        $workouts = Workout::with('exercises.exerciseSets')
            ->where('user_id', $userId)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $catalogExercises = ExerciseCatalog::orderBy('muscle_group')
            ->orderBy('name')
            ->get();

        $userExercises = Exercise::with('exerciseSets')
            ->whereHas('workout', fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc('id')
            ->get();

        $exerciseHistory = [];

        foreach ($userExercises as $ex) {
            $key = mb_strtolower(trim($ex->name));
            if ($key === '') {
                continue;
            }

            $latestSetWeight = $ex->exerciseSets->last()?->weight ?? $ex->weight;
            $maxSetWeight = $ex->exerciseSets->max('weight') ?? $ex->weight;
            $candidatePr = max (
                (float) ($ex->pr ?? 0),
                (float) ($maxSetWeight ?? 0)
            );

            if (!isset($exerciseHistory[$key])) {
                $exerciseHistory[$key] = [
                    'last_weight'   => $latestSetWeight !== null ? (float) $latestSetWeight : null,
                    'best_pr'       => $candidatePr > 0 ? $candidatePr : null,
                    'muscle_group'  => $ex->muscle_group,
                    'media_url'     => $ex->media_url,
                ];
            } else {
                if ($exerciseHistory[$key]['best_pr'] === null && $candidatePr > 0) {
                    $exerciseHistory[$key]['best_pr'] = $candidatePr;
                } elseif ($candidatePr > ($exerciseHistory[$key]['best_pr'] ?? 0)) {
                    $exerciseHistory[$key]['best_pr'] = $candidatePr;
                }
            }
        }

        return view('workouts.index', compact('workouts', 'catalogExercises', 'exerciseHistory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'workout_number'    => 'nullable|integer|min:1',
            'date'              => 'required|date',
        ]);

        Workout::create([
            'user_id'           => auth()->id(),
            'title'             => $validated['title'],
            'workout_number'    => $validated['workout_number'] ?? null,
            'date'              => $validated['date'],
        ]);

        return redirect()->route('workouts.index')->with('success', 'Workout created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Workout $workout)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Workout $workout)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'workout_number'    => 'required|integer|min:1',
            'date'              => 'required|date',
        ]);

        $workout->update($validated);

        return redirect()->route('workouts.index')->with('success', 'Workout updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }

        $workout->delete();

        return redirect()->route('workouts.index')->with('success', 'Workout deleted.');
    }

    public function storeExercise(Request $request, Workout $workout) {
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'catalog_id'    => 'nullable|exists:exercise_catalogs,id',
            'name'          => 'required|string|max:255',
            'muscle_group'  => 'nullable|string|max:100',
            'pr'            => 'nullable|numeric|min:0',
            'media_url'     => 'nullable|string|max:500',
            'sets'          => 'required|array|min:1',
            'sets.*.reps'   => 'required|integer|min:1',
            'sets.*.weight' => 'required|numeric|min:0',
        ]);

        $catalogItem = !empty($validated['catalog_id']) ? ExerciseCatalog::find($validated['catalog_id']) : null;

        $name = trim((string) ($validated['name'] ?? ''));
        if ($name === '' && $catalogItem) {
            $name = $catalogItem->name;
        }

        if ($name === '') {
            return back()
                ->withErrors(['name' => 'Choose a preset exercise or enter an exercise name.'])
                ->withInput();
        }
        
        $musclueGroup = !empty($validated['muscle_group']) ? $validated['muscle_group'] : $catalogItem?->muscle_group;

        $mediaUrl = !empty($validated['media_url']) ? $validated['media_url'] : $catalogItem?->media_url;

        $setsData = array_values($validated['sets']);
        $firstSet = $setsData[0];
        $lastSet = $setsData[count($setsData) - 1];
        $maxWeightInSets = collect($setsData)->max(fn ($s) => (float) $s['weight']);

        $prValue = isset($validated['pr']) && $validated['pr'] != null ? max((float) $validated['pr'], (float) $maxWeightInSets) : ($maxWeightInSets > 0 ? (float) $maxWeightInSets : null);

        $exercise = $workout->exercises()->create([
            'name'              => $name,
            'muscle_group'      => $musclueGroup,
            'sets'              => count($setsData),
            'reps'              => (int) $firstSet['reps'],
            'weight'            => (float) $lastSet['weight'],
            'pr'                => $prValue,
            'media_url'         => $mediaUrl,
        ]);

        foreach ($setsData as $index => $setRow) {
            $exercise->exerciseSets()->create([
                'set_number'    => $index + 1,
                'reps'          => (int) $setRow['reps'],
                'weight'        => (float) $setRow['weight'],
            ]);
        }

        return redirect()->route('workouts.index')->with('success', 'Exercise and sets logged successfully.');
    }

    public function updateExercise(Request $request, Exercise $exercise) {
        if ($exercise->workout->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'muscle_group'  => 'nullable|string|max:100',
            'sets'          => 'required|integer|min:1',
            'reps'          => 'required|integer|min:1',
            'weight'        => 'required|numeric|min:0',
            'pr'            => 'nullable|numeric|min:0',
            'media_url'     => 'nullable|string|max:500',
        ]);

        $exercise->update($validated);

        return redirect()->route('workouts.index')->with('success', 'Exercise updated.');
    }

    public function destroyExercise(Exercise $exercise) {
        if ($exercise->workout->user_id !== auth()->id()) {
            abort(403);
        }

        $exercise->delete();

        return redirect()->route('workouts.index')->with('success', 'Exercise removed.');
    }
}
