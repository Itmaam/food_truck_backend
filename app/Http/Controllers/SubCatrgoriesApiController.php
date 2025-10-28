<?php

namespace App\Http\Controllers;

use App\Http\Concerns\AbstractCrudController;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCatrgoriesApiController extends AbstractCrudController
{
    protected array $except = ['create', 'update', 'delete'];

    protected function getModel(): string
    {
        return SubCategory::class;
    }
}
