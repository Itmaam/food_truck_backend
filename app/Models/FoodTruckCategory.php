<?php
// FoodTruckCategory.php (pivot model)
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodTruckCategory extends Pivot
{
    use SoftDeletes;
}
