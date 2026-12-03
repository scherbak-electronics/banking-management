<?php

namespace App\Filament\Resources\Exports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class ExportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date_from')->label('Період від')->required()->default(now()->startOfMonth()),
                DatePicker::make('date_to')->label('Період до')->required()->default(now())->afterOrEqual('date_from'),
            ]);
    }
}
