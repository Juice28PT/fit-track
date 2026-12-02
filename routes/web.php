<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MealController;
use App\Http\Controllers\WorkoutController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth', 'profile.complete')->group(function() {
    Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
    Route::get('/meals/{meal}/edit', [MealController::class, 'edit'])->name('meals.edit');
    Route::put('/meals/{meal}', [MealController::class, 'update'])->name('meals.update');
    Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
    Route::delete('/meals/{meal}', [MealController::class, 'destroy'])->name('meals.destroy');

    Route::get('/workouts', function () {
        return view('workouts.index');
    })->name('workouts.index');

    Route::get('/workouts', [WorkoutController::class, 'index'])->name('workouts.index');
    Route::post('/workouts', [WorkoutController::class, 'store'])->name('workouts.store');
    Route::patch('/workouts/{workout}', [WorkoutController::class, 'update'])->name('workouts.update');
    Route::delete('/workouts/{workout}', [WorkoutController::class, 'destroy'])->name('workouts.destroy');
    Route::post('/workouts/{workout}/finish', [WorkoutController::class, 'finish'])->name('workouts.finish');
    Route::delete('/workouts/{workout}/cancel', [WorkoutController::class, 'cancel'])->name('workouts.cancel');

    Route::post('/workout/{workout}/exercises', [WorkoutController::class, 'storeExercise'])->name('workouts.exercises.store');
    Route::patch('/exercises/{exercise}', [WorkoutController::class, 'updateExercise'])->name('exercises.update');
    Route::delete('/exercises/{exercise}', [WorkoutController::class, 'destroyExercise'])->name('exercises.destroy');
});

require __DIR__.'/auth.php';
