<?php

namespace App\Filament\Resources\Exports\Pages;

use App\Filament\Resources\Exports\ExportResource;
use App\Services\Exports\StatementExportGenerator;
use Filament\Resources\Pages\CreateRecord;

class CreateExport extends CreateRecord
{
    protected static string $resource = ExportResource::class;

    protected function afterCreate(): void
    {
        app(StatementExportGenerator::class)->generate($this->record);
    }
}
