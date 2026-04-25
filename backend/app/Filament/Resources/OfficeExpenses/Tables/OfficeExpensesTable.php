<?php

namespace App\Filament\Resources\OfficeExpenses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OfficeExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('expense_date', 'desc')
            ->columns([
                TextColumn::make('expense_date')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('expense_type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'kira' => 'warning',
                        'maas' => 'danger',
                        'fatura' => 'info',
                        'ekipman' => 'gray',
                        'pazarlama' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'kira' => 'Kira',
                        'fatura' => 'Fatura',
                        'maas' => 'Maaş',
                        'ekipman' => 'Ekipman',
                        'pazarlama' => 'Pazarlama',
                        'diger' => 'Diğer',
                        default => $state,
                    }),

                TextColumn::make('amount_try')
                    ->label('Tutar (TRY)')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                TextColumn::make('currency')
                    ->label('Döviz')
                    ->badge()
                    ->color(fn ($state) => match($state) { 'USD' => 'success', 'EUR' => 'info', default => 'gray' })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('amount_original')
                    ->label('Orijinal Tutar')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('description')
                    ->label('Açıklama')
                    ->limit(50)
                    ->placeholder('—'),

                TextColumn::make('createdBy.name')
                    ->label('Kaydeden')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('expense_type')
                    ->label('Gider Türü')
                    ->options([
                        'kira' => 'Kira',
                        'fatura' => 'Fatura',
                        'maas' => 'Maaş',
                        'ekipman' => 'Ekipman',
                        'pazarlama' => 'Pazarlama',
                        'diger' => 'Diğer',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
