<?php

namespace App\Filament\Resources\MonobankConnections\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MonobankConnectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Назва підключення')
                    ->default('Основний ФОП')
                    ->required()
                    ->maxLength(255),
                TextInput::make('token')
                    ->label('Токен Monobank API')
                    ->password()
                    ->revealable(false)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->formatStateUsing(fn (): null => null)
                    ->helperText('Токен зберігається у зашифрованому вигляді та не показується після збереження.'),
            ]);
    }
}
