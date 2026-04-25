<?php

namespace App\Filament\Resources\Investors;

use App\Filament\Resources\Investors\Pages\CreateInvestor;
use App\Filament\Resources\Investors\Pages\EditInvestor;
use App\Filament\Resources\Investors\Pages\ListInvestors;
use App\Filament\Resources\Investors\RelationManagers\PropertiesRelationManager;
use App\Filament\Resources\Investors\RelationManagers\TransactionsRelationManager;
use App\Filament\Resources\Investors\Schemas\InvestorForm;
use App\Filament\Resources\Investors\Tables\InvestorsTable;
use App\Models\Investor;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class InvestorResource extends Resource
{
    protected static ?string $model = Investor::class;

    public static function getNavigationGroup(): string|\UnitEnum|null { return 'Portföy Yönetimi'; }
    public static function getModelLabel(): string { return 'Yatırımcı'; }
    public static function getPluralModelLabel(): string { return 'Yatırımcılar'; }
    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-users'; }

    public static function form(Schema $schema): Schema
    {
        return InvestorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvestorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PropertiesRelationManager::class,
            TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvestors::route('/'),
            'create' => CreateInvestor::route('/create'),
            'edit' => EditInvestor::route('/{record}/edit'),
        ];
    }
}
