<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use App\Models\BankAccount;
use App\Models\StatementImport;
use App\Services\Monobank\StatementImporter;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('fetchStatement')
                ->label('Отримати виписку')
                ->icon('heroicon-o-arrow-down-tray')
                ->schema([
                    Select::make('bank_account_id')
                        ->label('Рахунок')
                        ->options(fn (): array => BankAccount::query()
                            ->with('client')
                            ->where('is_active', true)
                            ->get()
                            ->mapWithKeys(fn (BankAccount $account): array => [
                                $account->id => trim($account->client->name.' · '.($account->iban ?: $account->external_id).' · '.$account->currency_code),
                            ])
                            ->all())
                        ->searchable()
                        ->required(),
                    DatePicker::make('date_from')->label('Від')->default(now()->startOfMonth())->required(),
                    DatePicker::make('date_to')->label('До')->default(now())->required()->afterOrEqual('date_from'),
                ])
                ->action(function (array $data, StatementImporter $importer): void {
                    $account = BankAccount::query()->findOrFail($data['bank_account_id']);
                    $statementImport = StatementImport::create([
                        'bank_account_id' => $account->id,
                        'date_from' => $data['date_from'],
                        'date_to' => $data['date_to'],
                        'status' => 'running',
                    ]);

                    try {
                        $count = $importer->import(
                            $account,
                            CarbonImmutable::parse($data['date_from'], 'Europe/Kyiv'),
                            CarbonImmutable::parse($data['date_to'], 'Europe/Kyiv'),
                        );
                        $statementImport->update(['status' => 'completed', 'transactions_count' => $count, 'completed_at' => now()]);
                        Notification::make()->title("Отримано операцій: {$count}")->success()->send();
                    } catch (Throwable $exception) {
                        $statementImport->update(['status' => 'failed', 'error_message' => $exception->getMessage()]);
                        Notification::make()->title('Не вдалося отримати виписку')->body($exception->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
