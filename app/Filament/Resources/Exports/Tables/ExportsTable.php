<?php

namespace App\Filament\Resources\Exports\Tables;

use App\Models\Export;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_from')->label('Від')->date('d.m.Y'),
                TextColumn::make('date_to')->label('До')->date('d.m.Y'),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('completed_at')->label('Сформовано')->dateTime('d.m.Y H:i'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Завантажити ZIP')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (Export $record): bool => filled($record->zip_path))
                    ->action(fn (Export $record): BinaryFileResponse => response()->download(storage_path('app/'.$record->zip_path), 'Export.zip')),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
