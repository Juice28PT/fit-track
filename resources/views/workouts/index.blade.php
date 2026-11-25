<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('FitTrack - Workouts') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                ← Go back to the Homepage
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    Workout Logs
                </h3>
                <p class="text-sm text-gray-600">
                    Here you can log workouts, add new exercises (muscle group, sets, reps, wheight, PR and photo/video), and track your progress.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>