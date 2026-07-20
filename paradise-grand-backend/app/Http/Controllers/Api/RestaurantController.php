<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestaurantReservation;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    // POST /api/restaurant/reservations
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date' => 'required|date',
            'time' => 'required',
            'guests' => 'required|integer|min:1',
        ]);

        $reservation = RestaurantReservation::create($validated);

        return response()->json(['message' => 'Table reservation request received', 'data' => $reservation], 201);
    }
}