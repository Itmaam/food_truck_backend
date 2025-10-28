<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class FoodTruckImage extends Model
{
    use SoftDeletes;

    protected $fillable = ['food_truck_id', 'image_path'];

    protected $hiddden = ['image_path'];

    protected $appends = ['image_url'];

    /**
     * Interact with the image url.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => asset('/storage/' . $attributes['image_path']),
            set: fn(mixed $value) => $value,
        );
    }

    public function foodTruck()
    {
        return $this->belongsTo(FoodTruck::class);
    }
}
