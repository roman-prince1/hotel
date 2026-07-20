<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventInquiry;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // POST /api/events/inquiries
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'event_type' => 'required|string|max:255',
            'event_date' => 'required|date',
            'guest_count' => 'nullable|integer|min:1',
            'message' => 'nullable|string',
        ]);

        $inquiry = EventInquiry::create($validated);

        return response()->json(['message' => 'Inquiry received successfully', 'data' => $inquiry], 201);
    }
}