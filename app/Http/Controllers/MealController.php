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

        return view('meals.index', compact('products', 'query', 'userMeals'));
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
            'food_name' => 'required|string',
            'calories' => 'required|numeric',
            'protein' => 'required|numeric',
            'carbs' => 'required|numeric',
            'fats' => 'required|numeric',
            'date' => 'required|date',
        ]);

        Meal::create([
            'user_id' => auth()->id(),
            'food_name' => $request->food_name,
            'calories' => $request->calories ?? 0,
            'protein' => $request->protein ?? 0,
            'carbs' => $request->carbs ?? 0,
            'fats' => $request->fats ?? 0,
            'sodium' => $request->sodium ?? 0,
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        //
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
