<?php

namespace App\Filament\Resources\MonobankConnections\Pages;

use App\Filament\Resources\MonobankConnections\MonobankConnectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonobankConnections extends ListRecords
{
    protected static string $resource = MonobankConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Підключити Monobank'),
        ];
    }
}
