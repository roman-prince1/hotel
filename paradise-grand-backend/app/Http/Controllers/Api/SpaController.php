<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SpaBooking;
use Illuminate\Http\Request;

class SpaController extends Controller
{
    // POST /api/spa/bookings
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'treatment' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $booking = SpaBooking::create($validated);

        return response()->json(['message' => 'Spa session request received', 'data' => $booking], 201);
    }
}