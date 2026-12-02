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

        $activeWorkout = Workout::with(['exercises.exerciseSets'])
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->latest('id')
            ->first();
        
        $completedWorkouts = Workout::with(['exercises.exerciseSets'])
            ->where('user_id', $userId)
            ->where('status', '!=', 'active')
            ->orderByDesc('date')
            ->orderByDesc('workout_number')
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

        $workoutSummary = session('workout_summary');

        return view('workouts.index', compact('activeWorkout', 'completedWorkouts', 'catalogExercises', 'exerciseHistory', 'workoutSummary'));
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
        $userId = auth()->id();

        $existingActive = Workout::where('user_id', $userId)
            ->where('status', 'active')
            ->first();
        
        if ($existingActive) {
            return redirect()->route('workouts.index')->withErrors(['title' => 'You already have an active workout. Finish or cancel it first.']);
        }

        $validated = $request->validate([
            'title'             => 'nullable|string|max:255',
            'date'              => 'nullable|date',
        ]);

        $nextNumber = ((int) Workout::where('user_id', $userId)->max('workout_number')) + 1;
        $now = now();

        Workout::create([
            'user_id'           => $userId,
            'title'             => !empty(trim((string) ($validated['title'] ?? ''))) ? trim($validated['title']) : 'Workout #' . $nextNumber,
            'workout_number'    => $nextNumber,
            'date'              => $validated['date'] ?? $now->toDateString(),
            'status'            => 'active',
            'started_at'        => $now,
        ]);

        return redirect()->route('workouts.index')->with('success', "Workout #{$nextNumber} started!");
    }

    public function finish(Workout $workout) {
        if ($workout->user_id != auth()->id()) {
            abort(403);
        }

        $workout->load('exercises.exerciseSets');

        if ($workout->exercises->isEmpty()) {
            return redirect()->route('workouts.index')->withErrors(['workout' => 'Add at least one exercise before finishing the workout (or cancel it).']);
        }

        $now = now();
        $startedAt = $workout->started_at ?? $workout->created_at ?? $now;
        $durationSeconds = max(0, $startedAt->diffInSeconds($now));

        $totalVolume = 0.0;
        $currentWorkoutMaxByExercise = [];

        foreach ($workout->exercises as $ex) {
            $key = mb_strtolower(trim($ex->name));
            $exMax = 0.0;

            if ($ex->exerciseSets->isNotEmpty()) {
                foreach ($ex->exerciseSets as $set) {
                    $w = (float) $set->weight;
                    $r = (int) $set->reps;
                    $totalVolume += ($w * $r);
                    if ($w > $exMax) {
                        $exMax = $w;
                    }
                }
            } else {
                $w = (float) ($ex->weight ?? 0);
                $r = (int) ($ex->reps ?? 0);
                $s = (int) ($ex->sets ?? 1);
                $totalVolume += ($w * $r * $s);
                $exMax = $w;
            }

            if ($key !== '' && $exMax > 0) {
                $currentWorkoutMaxByExercise[$key] = max($currentWorkoutMaxByExercise[$key] ?? 0.0, $exMax);
            }
        }

        $previousExercises = Exercise::with('exerciseSets')
            ->whereHas('workout', fn ($q) => $q->where('user_id', $workout->user_id)->where('id', '!=', $workout->id))
            ->get();
        
        $previousBestByExercise = [];

        foreach ($previousExercises as $prevEx) {
            $key = mb_strtolower(trim($prevEx->name));
            if ($key === '') {
                continue;
            }

            $prevMax = max((float) ($prevEx->pr ?? 0), (float) ($prevEx->exerciseSets->max('weight') ?? 0), (float) ($prevEx->weight ?? 0));

            if ($prevMax > 0) {
                $previousBestByExercise[$key] = max($previousBestByExercise[$key] ?? 0.0, $prevMax);
            }
        }
        
        $newPrs = [];

        foreach ($currentWorkoutMaxByExercise as $key => $currentMax) {
            $prevBest = $previousBestByExercise[$key] ?? null;

            if ($prevBest !== null && $currentMax > $prevBest) {
                $matchingExercise = $workout->exercises->first(fn ($e) => mb_strtolower(trim($e->name)) === $key);

                $newPrs[] = [
                    'exercise'  => $matchingExercise?->name ?? ucfirst($key),
                    'new_pr'    => $currentMax,
                    'prev_pr'   => $prevBest,
                ];
            }
        }

        $workout->update([
            'status'            => 'completed',
            'ended_at'          => $now,
            'duration_seconds'  => $durationSeconds,
        ]);

        $hours = intdiv($durationSeconds, 3600);
        $minutes = intdiv($durationSeconds % 3600, 60);
        $seconds = $durationSeconds % 60;
        $formattedDuration = $hours > 0 ? sprintf('%dh %02dm', $hours, $minutes) : sprintf('%dm %02ds', $minutes, $seconds);

        return redirect()->route('workouts.index')->with('workout_summary', [
            'title'                 => $workout->title,
            'workout_number'        => $workout->workout_number,
            'started_time'          => $startedAt->format('H:i'),
            'ended_time'            => $now->format('H:i'),
            'duration_formatted'    => $formattedDuration,
            'total_volume'          => round($totalVolume, 2),
            'new_prs'               => $newPrs,
        ]);
    }

    public function cancel(Workout $workout) {
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }

        $workout->delete();

        return redirect()->route('workouts.index')->with('success', 'Active workout discarded.');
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

        if ($workout->status !== 'active') {
            return redirect()->route('workouts.index')->withErrors(['name' => 'Exercises can only be added to an active workout.']);
        }

        $validated = $request->validate([
            'catalog_id'    => 'nullable|exists:exercise_catalogs,id',
            'name'          => 'nullable|string|max:255',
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
        
        $muscleGroup = !empty($validated['muscle_group']) ? $validated['muscle_group'] : $catalogItem?->muscle_group;

        $mediaUrl = !empty($validated['media_url']) ? $validated['media_url'] : $catalogItem?->media_url;

        $setsData = array_values($validated['sets']);
        $firstSet = $setsData[0];
        $lastSet = $setsData[count($setsData) - 1];
        $maxWeightInSets = collect($setsData)->max(fn ($s) => (float) $s['weight']);

        $prValue = isset($validated['pr']) && $validated['pr'] != null ? max((float) $validated['pr'], (float) $maxWeightInSets) : ($maxWeightInSets > 0 ? (float) $maxWeightInSets : null);

        $exercise = $workout->exercises()->create([
            'name'              => $name,
            'muscle_group'      => $muscleGroup,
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
