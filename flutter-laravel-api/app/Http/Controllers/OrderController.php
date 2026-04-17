<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Fetch all orders for the logged-in user
    public function index()
    {
        // Get orders belonging only to the authenticated user, newest first
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'food_name' => 'required|string',
            'price' => 'required|string',
            'quantity' => 'required|integer',
        ]);

        $userId = Auth::id(); // Kinukuha ang ID ng kasalukuyang user

        // 2. CHECK: Meron na bang ganitong pagkain sa listahan ng user?
        $existingOrder = Order::where('user_id', $userId)
                              ->where('food_name', $request->food_name)
                              ->first();

        if ($existingOrder) {
            // TAMA (Gusto ni Sir): Kung meron na, i-update lang ang quantity (+1)
            $existingOrder->quantity = $existingOrder->quantity + 1;
            $existingOrder->save();

            return response()->json([
                'message' => 'Quantity updated successfully!',
                'order' => $existingOrder
            ], 200);
        } else {
            // Kung wala pa, gagawa ng bagong row
            $order = Order::create([
                'user_id' => $userId, 
                'food_name' => $request->food_name,
                'price' => $request->price,
                'quantity' => $request->quantity,
            ]);

            return response()->json([
                'message' => 'Order placed successfully!',
                'order' => $order
            ], 201);
        }
    }
}