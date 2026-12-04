<?php

namespace App\Filament\Resources\BankAccounts\Pages;

use App\Filament\Resources\BankAccounts\BankAccountResource;
use App\Models\MonobankConnection;
use App\Services\Monobank\ConnectionVerifier;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListBankAccounts extends ListRecords
{
    protected static string $resource = BankAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('fetchAccounts')
                ->label('Отримати рахунки')
                ->icon('heroicon-o-arrow-path')
                ->schema([
                    Select::make('connection_id')
                        ->label('Підключення Monobank')
                        ->options(MonobankConnection::query()->pluck('name', 'id'))
                        ->required(),
                ])
                ->action(function (array $data, ConnectionVerifier $verifier): void {
                    $connection = MonobankConnection::query()->findOrFail($data['connection_id']);

                    try {
                        $count = $verifier->verify($connection);

                        Notification::make()
                            ->title("Отримано рахунків: {$count}")
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        $connection->update(['status' => 'failed', 'checked_at' => now()]);

                        Notification::make()
                            ->title('Не вдалося отримати рахунки')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
