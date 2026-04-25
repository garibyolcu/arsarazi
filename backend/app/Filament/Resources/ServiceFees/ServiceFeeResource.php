<?php

namespace App\Filament\Resources\ServiceFees;

use App\Filament\Resources\ServiceFees\Pages\CreateServiceFee;
use App\Filament\Resources\ServiceFees\Pages\EditServiceFee;
use App\Filament\Resources\ServiceFees\Pages\ListServiceFees;
use App\Filament\Resources\ServiceFees\Schemas\ServiceFeeForm;
use App\Filament\Resources\ServiceFees\Tables\ServiceFeesTable;
use App\Models\ServiceFee;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ServiceFeeResource extends Resource
{
    protected static ?string $model = ServiceFee::class;

    public static function getNavigationGroup(): string|\UnitEnum|null { return 'Raporlar'; }
    public static function getModelLabel(): string { return 'Hizmet Bedeli'; }
    public static function getPluralModelLabel(): string { return 'Hizmet Bedelleri'; }
    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-currency-dollar'; }

    public static function form(Schema $schema): Schema
    {
        return ServiceFeeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceFeesTable::configure($table);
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
            'index' => ListServiceFees::route('/'),
            'create' => CreateServiceFee::route('/create'),
            'edit' => EditServiceFee::route('/{record}/edit'),
        ];
    }
}
