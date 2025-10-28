<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Review;

class FoodTruck extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'opening_time',
        'closing_time',
        'phone',
        'website',
        'latitude',
        'longitude',
        'user_id',
        'restaurant_type',
    ];
    // add avg rating and review count to fillable
    protected $appends = ['avg_rating', 'review_count'];

    protected function getAvgRatingAttribute()
    {
        return $this->reviews()->avg('rating');
    }

    protected function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    protected function casts()
    {
        return ['latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'restaurant_type' => 'integer','rating' => 'float:2'];
    }

    public function workingHours()
    {
        return $this->hasMany(FoodTruckWorkingHours::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the restaurant type for the food truck.
     */
    public function restaurantType()
    {
        return $this->belongsTo(RestaurantType::class, 'restaurant_type', 'id');
    }

    /**
     * Get the images for the food truck.
     */
    public function images()
    {
        return $this->hasMany(FoodTruckImage::class);
    }

    /**
     * Get the menu items for the food truck.
     */
    public function menuItems()
    {
        return $this->hasMany(FoodTruckMenu::class);
    }

    /**
     * The categories that belong to the food truck.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'food_truck_categories');
    }

    /**
     * The subcategories that belong to the food truck.
     */
    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'food_truck_sub_categories');
    }

    /**
     * Scope to filter by multiple categories
     */
    public function scopeByCategories($query, array $categoryIds)
    { // Ensure we have valid integers
        $categoryIds = array_filter(array_map('intval', $categoryIds));

        if (empty($categoryIds)) {
            return $query;
        }

        return $query->whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds); // Explicitly specify the table
        });
    }

    /**
     * Scope to filter by multiple subcategories
     */
    public function scopeBySubCategories($query, array $subCategoryIds)
    {
        $subCategoryIds = array_filter(array_map('intval', $subCategoryIds));

        if (empty($subCategoryIds)) {
            return $query;
        }

        return $query->whereHas('subCategories', function ($q) use ($subCategoryIds) {
            $q->whereIn('sub_categories.id', $subCategoryIds);
        });
    }

    /**
     * Scope to filter by both categories AND subcategories
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $categoryIds
     * @param array $subCategoryIds
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByCategoriesAndSubCategories($query, array $categoryIds = [], array $subCategoryIds = [])
    {
        $categoryIds = array_filter(array_map('intval', $categoryIds));
        $subCategoryIds = array_filter(array_map('intval', $subCategoryIds));

        return $query->when(!empty($categoryIds), function ($q) use ($categoryIds) {
            $q->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            });
        })
            ->when(!empty($subCategoryIds), function ($q) use ($subCategoryIds) {
                $q->whereHas('subCategories', function ($q) use ($subCategoryIds) {
                    $q->whereIn('sub_categories.id', $subCategoryIds);
                });
            });
    }

    /**
     * Scope to filter by categories OR subcategories
     */
    public function scopeByCategoriesOrSubCategories($query, array $categoryIds = [], array $subCategoryIds = [])
    {
        return $query->where(function ($q) use ($categoryIds, $subCategoryIds) {
            $q->when(!empty($categoryIds), function ($q) use ($categoryIds) {
                $q->orWhereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            })
                ->when(!empty($subCategoryIds), function ($q) use ($subCategoryIds) {
                    $q->orWhereHas('subCategories', function ($q) use ($subCategoryIds) {
                        $q->whereIn('sub_categories.id', $subCategoryIds);
                    });
                });
        });
    }

    /**
     * Scope to find food trucks near a location
     */
    public function scopeNearby($query, $latitude, $longitude, $radius = 10)
    {
        return $query->selectRaw("
            *,
            ( 6371 * acos( cos( radians(?) ) *
              cos( radians( latitude ) ) *
              cos( radians( longitude ) - radians(?) ) +
              sin( radians(?) ) *
              sin( radians( latitude ) ) ) ) AS distance
        ", [$latitude, $longitude, $latitude])
            ->having('distance', '<', $radius)
            ->orderBy('distance');
    }
}
