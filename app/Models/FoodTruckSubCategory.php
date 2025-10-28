<?php
// FoodTruckSubCategory.php (pivot model)
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodTruckSubCategory extends Pivot
{
    use SoftDeletes;
}
