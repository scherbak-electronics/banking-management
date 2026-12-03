<?php

namespace App\Filament\Resources\MonobankConnections;

use App\Filament\Resources\MonobankConnections\Pages\CreateMonobankConnection;
use App\Filament\Resources\MonobankConnections\Pages\EditMonobankConnection;
use App\Filament\Resources\MonobankConnections\Pages\ListMonobankConnections;
use App\Filament\Resources\MonobankConnections\Schemas\MonobankConnectionForm;
use App\Filament\Resources\MonobankConnections\Tables\MonobankConnectionsTable;
use App\Models\MonobankConnection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MonobankConnectionResource extends Resource
{
    protected static ?string $model = MonobankConnection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'підключення Monobank';

    protected static ?string $pluralModelLabel = 'Підключення Monobank';

    protected static ?string $navigationLabel = 'Підключення';

    protected static string|UnitEnum|null $navigationGroup = 'Monobank';

    public static function form(Schema $schema): Schema
    {
        return MonobankConnectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonobankConnectionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonobankConnections::route('/'),
            'create' => CreateMonobankConnection::route('/create'),
            'edit' => EditMonobankConnection::route('/{record}/edit'),
        ];
    }
}
