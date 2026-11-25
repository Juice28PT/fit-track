<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('FitTrack - Nutrition Log & API') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Barra de Pesquisa na API -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Food Search (Open Food Facts API)</h3>
                
                <form method="GET" action="{{ route('meals.index') }}" class="flex gap-4">
                    <input type="text" name="query" value="{{ $query ?? '' }}" placeholder="Ex: Rice, Chiken, Oats..." class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm flex-1">
                    <x-primary-button>Search</x-primary-button>
                </form>

                <!-- Resultados da API -->
                @if(!empty($products))
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($products as $product)
                            @php
                                $nutrients = $product['nutriments'] ?? [];
                                $name = $product['product_name'] ?? 'Product without name';
                                $kcal = $nutrients['energy-kcal_100g'] ?? $nutrients['energy-kcal'] ?? 0;
                                $proteins = $nutrients['proteins_100g'] ?? 0;
                                $carbs = $nutrients['carbohydrates_100g'] ?? 0;
                                $fats = $nutrients['fat_100g'] ?? 0;
                                $sodium = $nutrients['sodium_100g'] ?? 0;
                            @endphp
                            <div class="border p-4 rounded-lg flex flex-col justify-between bg-gray-50">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $name }}</h4>
                                    <p class="text-sm text-gray-600">Calories (100g): {{ $kcal }} kcal</p>
                                    <p class="text-xs text-gray-500">P: {{ $proteins }}g | C: {{ $carbs }}g | F: {{ $fats }}g | Sodium: {{ $sodium }}g</p>
                                </div>
                                
                                <!-- Formulário para Guardar (CRUD - Create) -->
                                <form method="POST" action="{{ route('meals.store') }}" class="mt-4">
                                    @csrf
                                    <input type="hidden" name="food_name" value="{{ $name }}">
                                    <input type="hidden" name="calories" value="{{ $kcal }}">
                                    <input type="hidden" name="protein" value="{{ $proteins }}">
                                    <input type="hidden" name="carbs" value="{{ $carbs }}">
                                    <input type="hidden" name="fats" value="{{ $fats }}">
                                    <input type="hidden" name="sodium" value="{{ $sodium }}">
                                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                    
                                    <x-secondary-button type="submit">Add to my log</x-secondary-button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @elseif(isset($query))
                    <p class="mt-4 text-gray-500">No product found for "{{ $query }}".</p>
                @endif
            </div>

            <!-- Listagem das Refeições Guardadas (CRUD - Read & Delete) -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">My Meal Log</h3>
                
                @if($userMeals->isEmpty())
                    <p class="text-gray-500">You haven't logged any meal yet.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Food</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Calories</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Protein</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($userMeals as $meal)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $meal->food_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $meal->calories }} kcal</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $meal->protein }}g</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $meal->date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <form method="POST" action="{{ route('meals.destroy', $meal->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>