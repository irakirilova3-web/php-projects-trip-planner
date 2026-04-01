<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WorldMapWidget extends Widget
{
    protected static bool $isDiscovered = true;
    protected string $view = 'filament.widgets.world-map-widget';
    
    public function getData(): array{
        return [
            'europe' => \App\Models\Trip::where('continent', 'europe')->count(),
            'africa' => \App\Models\Trip::where('continent', 'africa')->count(),
            'asia' => \App\Models\Trip::where('continent', 'asia')->count(),
            'north_america' => \App\Models\Trip::where('continent', 'north_america')->count(),
            'south_america' => \App\Models\Trip::where('continent', 'south_america')->count(),
            'oceania' => \App\Models\Trip::where('continent', 'oceania')->count(),
        ];
    }
}

