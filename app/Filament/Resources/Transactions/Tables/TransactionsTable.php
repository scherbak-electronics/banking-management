<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Support\CurrencyCode;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('occurred_at')->label('Дата')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('counterparty_name')->label('Контрагент')->searchable()->limit(40),
                TextColumn::make('description')->label('Призначення')->limit(50),
                TextColumn::make('amount_minor')->label('Сума')->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', ' ')),
                TextColumn::make('currency_code')->label('Валюта')->formatStateUsing(fn (string $state): string => CurrencyCode::normalize($state)),
                IconColumn::make('hold')->label('Hold')->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
