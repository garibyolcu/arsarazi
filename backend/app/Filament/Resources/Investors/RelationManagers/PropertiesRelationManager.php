<?php

namespace App\Filament\Resources\Investors\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PropertiesRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'properties';
    protected static ?string $title = 'Mülkler';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ada')
                    ->label('Ada/Parsel')
                    ->formatStateUsing(fn ($record) => $record->ada . '/' . $record->parsel)
                    ->searchable(),

                TextColumn::make('property_type')
                    ->label('Tür')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('area_m2')
                    ->label('Alan (m²)')
                    ->numeric(decimalPlaces: 2),

                TextColumn::make('district.name')
                    ->label('İlçe'),

                TextColumn::make('province.name')
                    ->label('İl'),

                TextColumn::make('pivot.share_percentage')
                    ->label('Pay (%)')
                    ->suffix('%'),

                TextColumn::make('pivot.acquired_date')
                    ->label('Edinim')
                    ->date('d.m.Y'),

                TextColumn::make('portfolio_status')
                    ->label('Durum')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'aktif' => 'success',
                        'satildi' => 'danger',
                        'potansiyel' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'aktif' => 'Aktif',
                        'satildi' => 'Satıldı',
                        'potansiyel' => 'Potansiyel',
                        'sadece_data' => 'Sadece Data',
                        default => $state,
                    }),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
