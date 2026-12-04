<?php

namespace App\Filament\Resources\Exports\Pages;

use App\Filament\Resources\Exports\ExportResource;
use App\Services\Exports\StatementExportGenerator;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Throwable;

class CreateExport extends CreateRecord
{
    protected static string $resource = ExportResource::class;

    protected static bool $canCreateAnother = false;

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Отримати звіт');
    }

    protected function afterCreate(): void
    {
        try {
            app(StatementExportGenerator::class)->generate($this->record);
        } catch (Throwable $exception) {
            $this->record->update(['status' => 'failed']);

            Notification::make()
                ->title('Не вдалося отримати звіт')
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }
}
