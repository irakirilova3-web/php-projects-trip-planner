<?php

namespace App\Filament\Resources\Destinations\Pages;

use App\Filament\Resources\Trips\TripResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class Countries extends Page
{
    use InteractsWithRecord;

    protected static string $resource = TripResource::class;

    protected string $view = 'filament.resources.trips.pages.countries';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public static function getPages(): array
    {
    return [
        // ...
        'sort' => Pages\Countries::route('/sort'),
    ];
    }
}
