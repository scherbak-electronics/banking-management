<?php

namespace App\Filament\Resources\BankAccounts\Tables;

use App\Models\BankAccount;
use App\Models\StatementImport;
use App\Services\Monobank\StatementImporter;
use App\Support\CurrencyCode;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Throwable;

class BankAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')->label('Тип')->badge(),
                TextColumn::make('currency_code')->label('Валюта')->formatStateUsing(fn (string $state): string => CurrencyCode::normalize($state)),
                TextColumn::make('iban')->label('IBAN')->copyable(),
                IconColumn::make('is_fop')->label('ФОП')->boolean(),
                TextColumn::make('transactions_count')->counts('transactions')->label('Операцій'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('importStatement')
                    ->label('Завантажити виписку')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->schema([
                        DatePicker::make('date_from')->label('Від')->default(now()->startOfMonth())->required(),
                        DatePicker::make('date_to')->label('До')->default(now())->required()->afterOrEqual('date_from'),
                    ])
                    ->action(function (BankAccount $record, array $data, StatementImporter $importer): void {
                        $statementImport = StatementImport::create([
                            'bank_account_id' => $record->id,
                            'date_from' => $data['date_from'],
                            'date_to' => $data['date_to'],
                            'status' => 'running',
                        ]);

                        try {
                            $count = $importer->import(
                                $record,
                                CarbonImmutable::parse($data['date_from'], 'Europe/Kyiv'),
                                CarbonImmutable::parse($data['date_to'], 'Europe/Kyiv'),
                            );
                            $statementImport->update(['status' => 'completed', 'transactions_count' => $count, 'completed_at' => now()]);
                            Notification::make()->title("Завантажено операцій: {$count}")->success()->send();
                        } catch (Throwable $exception) {
                            $statementImport->update(['status' => 'failed', 'error_message' => $exception->getMessage()]);
                            Notification::make()->title('Не вдалося завантажити виписку')->body($exception->getMessage())->danger()->send();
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
