<?php

namespace App\Filament\Resources\ServiceFees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServiceFeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('paid_at', 'desc')
            ->columns([
                TextColumn::make('paid_at')
                    ->label('Ödeme Tarihi')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('amount_try')
                    ->label('Tutar')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                TextColumn::make('currency')
                    ->label('Döviz')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'USD' => 'success',
                        'EUR' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('amount_original')
                    ->label('Orijinal')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('investor.first_name')
                    ->label('Yatırımcı')
                    ->formatStateUsing(fn ($record) => $record->investor?->full_name ?? '—'),

                TextColumn::make('receivedBy.name')
                    ->label('Danışman')
                    ->placeholder('—'),

                TextColumn::make('transaction_id')
                    ->label('İşlem')
                    ->formatStateUsing(fn ($record) => $record->transaction
                        ? ($record->transaction->property?->ada . '/' . $record->transaction->property?->parsel)
                        : '—'
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('notes')
                    ->label('Not')
                    ->limit(40)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('currency')
                    ->label('Döviz')
                    ->options(['TRY' => 'TRY', 'USD' => 'USD', 'EUR' => 'EUR']),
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
