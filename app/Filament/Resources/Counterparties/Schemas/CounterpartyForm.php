<?php

namespace App\Filament\Resources\Counterparties\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CounterpartyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Назва')->required()->maxLength(255),
                TextInput::make('edrpou')->label('ЄДРПОУ / РНОКПП')->maxLength(32),
                TagsInput::make('ibans')->label('IBAN'),
                Toggle::make('requires_review')->label('Потребує перевірки'),
            ]);
    }
}
