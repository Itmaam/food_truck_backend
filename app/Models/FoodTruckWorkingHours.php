<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodTruckWorkingHours extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_truck_id',
        'day',
        'opening_time',
        'closing_time',
        'is_closed'
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];
}
