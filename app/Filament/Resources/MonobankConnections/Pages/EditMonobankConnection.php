<?php

namespace App\Filament\Resources\MonobankConnections\Pages;

use App\Filament\Resources\MonobankConnections\MonobankConnectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonobankConnection extends EditRecord
{
    protected static string $resource = MonobankConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
