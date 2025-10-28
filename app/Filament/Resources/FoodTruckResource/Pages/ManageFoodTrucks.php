<?php

namespace App\Filament\Resources\FoodTruckResource\Pages;

use App\Filament\Resources\FoodTruckResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageFoodTrucks extends ManageRecords
{
    protected static string $resource = FoodTruckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
