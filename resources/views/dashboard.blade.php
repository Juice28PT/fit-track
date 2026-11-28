<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('FitTrack Hub') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-900">
                        Welcome back, {{ Auth::user()->name }}!
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Choose what you want to manage today in FitTrack.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('meals.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:border-gray-400 transition">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xl font-bold text-gray-900">Meals</h4>
                            <span class="text-xs font-semibold uppercase px-2.5 py=1 rounded bg-gray-100 text-gray-700">
                                API+Log
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">
                            Search Foods using the Open Food Facts API, log meals, and track calories and macros.
                        </p>
                        <span class="inline-block text-sm font-semibold text-gray-900 underline">
                            Open Meals ->
                        </span>
                    </a>

                    <a href="{{ route('workouts.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:border-gray-400 transition">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xl font-bold text-gray-900">Workouts</h4>
                            <span class="text-xs font-semibold uppercase px-2.5 py=1 rounded bg-gray-100 text-gray-700">
                                Training CRUD
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">
                            Create workouts, manage exercises, sets, reps, weights and personal records (PR).
                        </p>
                        <span class="inline-block text-sm font-semibold text-gray-900 underline">
                            Open Workouts ->
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
