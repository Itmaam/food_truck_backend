<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantType extends Model
{
    protected $fillable = [
        'name',
        'is_active',
        'image',
        'ar_lang',
    ];

    protected $appends = [
        'image_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute()
    {
        return asset('images/restaurant_types/' . $this->image);
    }

    public function foodTrucks()
    {
        return $this->hasMany(FoodTruck::class, 'restaurant_type', 'id');
    }
}
