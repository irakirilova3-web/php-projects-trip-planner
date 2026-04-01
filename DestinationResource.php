<?php

namespace App\Filament\Resources\Destinations;

use App\Filament\Resources\Destinations\Pages\CreateDestination;
use App\Filament\Resources\Destinations\Pages\EditDestination;
use App\Filament\Resources\Destinations\Pages\ListDestinations;
use App\Filament\Resources\Destinations\Pages\ViewDestination;
use App\Filament\Resources\Destinations\Schemas\DestinationForm;
use App\Filament\Resources\Destinations\Schemas\DestinationInfolist;
use App\Filament\Resources\Destinations\Tables\DestinationsTable;
use App\Models\Destination;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// Ressource Filament pour la gestion des destinations dans le panneau d'administration.
class DestinationResource extends Resource
{
    // Modèle Eloquent associé à cette ressource.
    protected static ?string $model = Destination::class;

    // Icône affichée dans le menu de navigation latéral.
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // Attribut utilisé comme titre de l'enregistrement (affiché dans les liens, fil d'ariane, etc.).
    protected static ?string $recordTitleAttribute = 'Destinations';

    // Définit la structure du formulaire de création / modification en déléguant à DestinationForm.
    public static function form(Schema $schema): Schema
    {
        return DestinationForm::configure($schema);
    }

    // Définit l'infolist (vue détaillée en lecture seule) en déléguant à DestinationInfolist.
    public static function infolist(Schema $schema): Schema
    {
        return DestinationInfolist::configure($schema);
    }

    // Définit les colonnes et actions du tableau de liste en déléguant à DestinationsTable.
    public static function table(Table $table): Table
    {
        return DestinationsTable::configure($table);
    }

    // Aucune relation supplémentaire n'est déclarée pour l'instant.
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // Déclare les pages disponibles pour cette ressource (liste, création, vue, édition).
    public static function getPages(): array
    {
        return [
            'index' => ListDestinations::route('/'),
            'create' => CreateDestination::route('/create'),
            'view' => ViewDestination::route('/{record}'),
            'edit' => EditDestination::route('/{record}/edit'),
        ];
    }
}
