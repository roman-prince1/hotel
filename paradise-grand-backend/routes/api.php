<?php

use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\SpaController;
use App\Http\Controllers\Api\RestaurantController;
use Illuminate\Support\Facades\Route;

// Rooms
Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);

// Bookings
Route::post('/bookings', [BookingController::class, 'store']);
Route::middleware('auth:sanctum')->get('/bookings', [BookingController::class, 'index']);

// Contact
Route::post('/contact', [ContactController::class, 'store']);

// Events
Route::post('/events/inquiries', [EventController::class, 'store']);

// Spa
Route::post('/spa/bookings', [SpaController::class, 'store']);

// Restaurant
Route::post('/restaurant/reservations', [RestaurantController::class, 'store']);