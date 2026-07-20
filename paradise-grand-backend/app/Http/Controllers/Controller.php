<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // POST /api/bookings
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'special_requests' => 'nullable|string',
            'payment_method' => 'required|in:card,mobile',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        $checkIn = new \DateTime($validated['check_in']);
        $checkOut = new \DateTime($validated['check_out']);
        $nights = $checkOut->diff($checkIn)->days;

        $subtotal = $room->price * $nights;
        $taxes = round($subtotal * 0.1925);
        $total = $subtotal + $taxes;

        $booking = Booking::create([
            'booking_reference' => 'PG-' . strtoupper(Str::random(6)),
            'user_id' => $request->user()?->id, // null if guest checkout
            'room_id' => $room->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'special_requests' => $validated['special_requests'] ?? null,
            'subtotal' => $subtotal,
            'taxes' => $taxes,
            'total' => $total,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        return response()->json($booking, 201);
    }

    // GET /api/bookings (for logged-in user)
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($bookings);
    }
}