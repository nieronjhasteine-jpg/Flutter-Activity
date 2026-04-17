<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // --- FUNCTIONALITY #1: REGISTRATION ---
    public function register(Request $request)
    {
        // 1. Validate the input format - In-update para sa mga bagong fields
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // 2. Save user to the Database (In-update ang fields dito)
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'contact_number' => $request->contact_number,
                'username' => $request->username,
                'password' => Hash::make($request->password),
            ]);
            return response()->json(['message' => 'Registration Successful', 'user' => $user], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Database Error: ' . $e->getMessage()], 500);
        }
    }

    // --- FUNCTIONALITY #2: LOGIN ---
    public function login(Request $request)
    {
        // 1. Validate the input - Pinalitan ang email ng username
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // 2. Find the user in the database - Username na ang gagamitin dito
        $user = User::where('username', $request->username)->first();

        // 3. Verify user existence and check password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid Login Details'
            ], 401);
        }

        // 4. Generate Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login Successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }
}