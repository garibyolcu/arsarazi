<?php

namespace App\Filament\Resources\Properties;

use App\Filament\Resources\Properties\Pages\CreateProperty;
use App\Filament\Resources\Properties\Pages\EditProperty;
use App\Filament\Resources\Properties\Pages\ListProperties;
use App\Filament\Resources\Properties\RelationManagers\MediaRelationManager;
use App\Filament\Resources\Properties\RelationManagers\OwnershipsRelationManager;
use App\Filament\Resources\Properties\RelationManagers\PricesRelationManager;
use App\Filament\Resources\Properties\RelationManagers\SourcesRelationManager;
use App\Filament\Resources\Properties\RelationManagers\TransactionsRelationManager;
use App\Filament\Resources\Properties\Schemas\PropertyForm;
use App\Filament\Resources\Properties\Tables\PropertiesTable;
use App\Models\Property;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    public static function getNavigationGroup(): string|\UnitEnum|null { return 'Portföy Yönetimi'; }
    public static function getModelLabel(): string { return 'Gayrimenkul'; }
    public static function getPluralModelLabel(): string { return 'Gayrimenkuller'; }
    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-home-modern'; }

    public static function form(Schema $schema): Schema
    {
        return PropertyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PricesRelationManager::class,
            OwnershipsRelationManager::class,
            MediaRelationManager::class,
            SourcesRelationManager::class,
            TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProperties::route('/'),
            'create' => CreateProperty::route('/create'),
            'edit' => EditProperty::route('/{record}/edit'),
        ];
    }
}
