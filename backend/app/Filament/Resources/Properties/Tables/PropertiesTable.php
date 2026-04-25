<?php

namespace App\Filament\Resources\Properties\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PropertiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ada')->label('Ada')->searchable()->sortable(),
                TextColumn::make('parsel')->label('Parsel')->searchable(),
                TextColumn::make('area_m2')->label('Alan (m²)')->sortable()->numeric(decimalPlaces: 2)->suffix(' m²'),
                TextColumn::make('province.name')->label('İl')->sortable()->searchable(),
                TextColumn::make('district.name')->label('İlçe')->sortable()->searchable(),
                TextColumn::make('property_type')->label('Cinsi')->badge()->color('info'),
                TextColumn::make('portfolio_status')->label('Durum')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'potansiyel' => 'warning',
                        'satildi' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('latestPrice.price_try')->label('Fiyat (₺)')->money('TRY')->sortable(),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
                TextColumn::make('source_type')->label('Kaynak')->badge()->color('gray'),
                TextColumn::make('created_at')->label('Eklenme')->dateTime('d.m.Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('property_type')->label('Cins')->options([
                    'arsa' => 'Arsa', 'tarla' => 'Tarla', 'bina' => 'Bina',
                    'daire' => 'Daire', 'dükkan' => 'Dükkan', 'depo' => 'Depo', 'villa' => 'Villa',
                ]),
                SelectFilter::make('portfolio_status')->label('Durum')->options([
                    'aktif' => 'Aktif', 'potansiyel' => 'Potansiyel',
                    'sadece_data' => 'Sadece Veri', 'satildi' => 'Satıldı',
                ]),
                SelectFilter::make('source_type')->label('Kaynak')->options([
                    'oz_portfoy' => 'Öz Portföy', 'harici' => 'Harici',
                ]),
                SelectFilter::make('zoning_status')->label('İmar')->options([
                    'imarsiz' => 'İmarsız', 'imarlı' => 'İmarlı', 'belirsiz' => 'Belirsiz',
                ]),
                SelectFilter::make('province_id')->label('İl')->relationship('province', 'name'),
            ])
            ->actions([EditAction::make(), ViewAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
