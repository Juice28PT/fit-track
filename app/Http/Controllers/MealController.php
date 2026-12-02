<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $selectedDate = $request->input('date', date('Y-m-d'));
        $products = [];

        if ($query) {
            try {
                $response = Http::withHeaders(['User-Agent' => 'FitTrackApp/1.0 (student-project@example.com)'
                ])
                ->timeout(0)
                ->get("https://world.openfoodfacts.org/cgi/search.pl", [
                    'search_terms' => $query,
                    'search_simple' => 1,
                    'action' => 'process',
                    'json' => 1,
                    'page_size' => 10
                ]);

                if ($response->successful()) {
                    $products = $response->json()['products'] ?? [];
                }
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                session()->flash('error', 'The external food API took to long to respond. Please try again.');
            }
            
        }

        $userMeals = Meal::where('user_id', auth()->id())->latest()->get();
        $mealsByType = $userMeals->groupBy('meal_type');

        return view('meals.index', compact('products', 'query', 'userMeals', 'mealsByType'));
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
        $request->validate([
            'meal_type' => 'required|in:breakfast,lunch,snack,dinner',
            'food_name' => 'required|string',
            'quantity_g' => 'required|numeric|min:1',
            'calories' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'carbs' => 'required|numeric|min:0',
            'fats' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $factor = $request->quantity_g / 100;

        Meal::create([
            'user_id' => auth()->id(),
            'meal_type' => $request->meal_type,
            'food_name' => $request->food_name,
            'quantity_g' => $request->quantity_g,
            'calories' => round(($request->calories ?? 0) * $factor, 1),
            'protein' => round(($request->protein ?? 0) * $factor, 1),
            'carbs' => round(($request->carbs ?? 0) * $factor, 1),
            'fats' => round(($request->fats ?? 0) * $factor, 1),
            'sodium' => round(($request->sodium ?? 0) * $factor, 3),
            'date' => $request->date,
        ]);

        return redirect()->route('meals.index')->with('success', 'Meal successfully registered.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meal $meal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meal $meal)
    {
        if ($meal->user_id !== auth()->id()) {
            abort(403);
        }

        return view('meals.edit', compact('meal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        if ($meal->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'meal_type' => 'required|in:breakfast,lunch,snack,dinner',
            'food_name' => 'required|string|max:255',
            'quantity_g' => 'required|numeric|min:1',
            'calories' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'carbs' => 'required|numeric|min:0',
            'fats' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $oldQty = $meal->quantity_g > 0 ? $meal->quantity_g : 100;
        $newQty = (float) $request->quantity_g;
        $ratio = ($newQty != $oldQty && (float) $request->calories == (float) $meal->calories) ? ($newQty / $oldQty) : 1;

        $meal->update([
            'meal_type' => $request->meal_type,
            'food_name' => $request->food_name,
            'quantity_g' => $newQty,
            'calories' => round($request->calories * $ratio, 1),
            'protein' => round($request->protein * $ratio, 1),
            'carbs' => round($request->carbs * $ratio, 1),
            'fats' => round($request->fats * $ratio, 1),
            'date' => $request->date,
        ]);

        return redirect()->route('meals.index', ['date' => $request->date])->with('success', 'Meal updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal)
    {
        //$meal = Meal::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        if ($meal->user_id !== auth()->id()) {
            abort(403);
        }
        $meal->delete();

        return redirect()->route('meals.index')->with('success', 'Meal deleted.');
    }
}
