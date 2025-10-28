<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodTruckMenu extends Model
{
    use SoftDeletes;

    protected $fillable = ['food_truck_id', 'name', 'price', 'description', 'image'];
    protected $appends = ['image_url'];

    /**
     * Interact with the image url.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => is_null($attributes['image']) ? null : asset('/storage/' . $attributes['image']),
            set: fn(mixed $value) => $value,
        );
    }
    public function foodTruck()
    {
        return $this->belongsTo(FoodTruck::class);
    }
}
