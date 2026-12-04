<?php

namespace App\Filament\Resources\MonobankConnections\Pages;

use App\Filament\Resources\MonobankConnections\MonobankConnectionResource;
use App\Services\Monobank\ConnectionVerifier;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Throwable;

class CreateMonobankConnection extends CreateRecord
{
    protected static string $resource = MonobankConnectionResource::class;

    protected static bool $canCreateAnother = false;

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Підключити');
    }

    protected function afterCreate(): void
    {
        try {
            $count = app(ConnectionVerifier::class)->verify($this->record);

            Notification::make()
                ->title('Підключення перевірено')
                ->body("Отримано рахунків: {$count}")
                ->success()
                ->send();
        } catch (Throwable $exception) {
            $this->record->update(['status' => 'failed', 'checked_at' => now()]);

            Notification::make()
                ->title('Підключення збережено, але перевірка не вдалася')
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }
}
