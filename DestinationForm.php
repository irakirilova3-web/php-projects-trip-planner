<?php

namespace App\Filament\Resources\Destinations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DestinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id')
                    ->relationship('trip', 'title')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                DatePicker::make('starts_at'),
                DatePicker::make('ends_at'),
            ]);
    }
}
