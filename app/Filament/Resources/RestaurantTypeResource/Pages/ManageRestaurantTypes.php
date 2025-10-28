<?php

namespace App\Filament\Resources\RestaurantTypeResource\Pages;

use App\Filament\Resources\RestaurantTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageRestaurantTypes extends ManageRecords
{
    protected static string $resource = RestaurantTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
