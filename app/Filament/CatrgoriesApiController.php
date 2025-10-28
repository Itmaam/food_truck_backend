<?php

namespace App\Http\Controllers;

use App\Http\Concerns\AbstractCrudController;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatrgoriesApiController extends AbstractCrudController
{
    protected array $except = ['create', 'update', 'delete'];

    protected function getModel(): string
    {
        return Category::class;
    }
}
