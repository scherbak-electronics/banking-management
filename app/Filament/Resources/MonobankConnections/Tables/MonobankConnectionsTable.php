<?php

namespace App\Filament\Resources\MonobankConnections\Tables;

use App\Models\MonobankConnection;
use App\Services\Monobank\AccountSynchronizer;
use App\Services\Monobank\MonobankApiClient;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Throwable;

class MonobankConnectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Підключення')
                    ->searchable(),
                TextColumn::make('owner_name')
                    ->label('Власник')
                    ->placeholder('Не перевірено'),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'connected' => 'Підключено',
                        'failed' => 'Помилка',
                        default => 'Нове',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'connected' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('checked_at')
                    ->label('Остання перевірка')
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('Ніколи'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('checkConnection')
                    ->label('Перевірити')
                    ->icon('heroicon-o-signal')
                    ->action(function (MonobankConnection $record, MonobankApiClient $client, AccountSynchronizer $synchronizer): void {
                        try {
                            $clientInfo = $client->clientInfo($record->token);

                            $record->update([
                                'owner_name' => $clientInfo['name'] ?? null,
                                'status' => 'connected',
                                'client_snapshot' => $clientInfo,
                                'checked_at' => now(),
                            ]);
                            $synchronizer->synchronize($record, $clientInfo);

                            Notification::make()
                                ->title('Підключення до Monobank працює')
                                ->body('Отримано рахунків: '.count($clientInfo['accounts'] ?? []))
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            $record->update([
                                'status' => 'failed',
                                'checked_at' => now(),
                            ]);

                            Notification::make()
                                ->title('Не вдалося перевірити підключення')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
