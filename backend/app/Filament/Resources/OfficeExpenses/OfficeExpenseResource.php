<?php

namespace App\Filament\Resources\OfficeExpenses;

use App\Filament\Resources\OfficeExpenses\Pages\CreateOfficeExpense;
use App\Filament\Resources\OfficeExpenses\Pages\EditOfficeExpense;
use App\Filament\Resources\OfficeExpenses\Pages\ListOfficeExpenses;
use App\Filament\Resources\OfficeExpenses\Schemas\OfficeExpenseForm;
use App\Filament\Resources\OfficeExpenses\Tables\OfficeExpensesTable;
use App\Models\OfficeExpense;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class OfficeExpenseResource extends Resource
{
    protected static ?string $model = OfficeExpense::class;

    public static function getNavigationGroup(): string|\UnitEnum|null { return 'Raporlar'; }
    public static function getModelLabel(): string { return 'Gider'; }
    public static function getPluralModelLabel(): string { return 'Ofis Giderleri'; }
    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-banknotes'; }

    public static function form(Schema $schema): Schema
    {
        return OfficeExpenseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OfficeExpensesTable::configure($table);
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
            'index' => ListOfficeExpenses::route('/'),
            'create' => CreateOfficeExpense::route('/create'),
            'edit' => EditOfficeExpense::route('/{record}/edit'),
        ];
    }
}
