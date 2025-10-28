<?php

namespace App\Filament\Resources\TOSResource\Pages;

use App\Filament\Resources\TOSResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTOS extends ManageRecords
{
    protected static string $resource = TOSResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
