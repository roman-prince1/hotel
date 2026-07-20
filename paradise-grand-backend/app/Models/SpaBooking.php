<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpaBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'treatment', 'date', 'time', 'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}