<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    // Lists all food for the Home Screen
    public function index()
    {
        return response()->json(Food::all());
    }

    // Saves new food (Requirement #5)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $food = Food::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return response()->json($food, 201);
    }
}