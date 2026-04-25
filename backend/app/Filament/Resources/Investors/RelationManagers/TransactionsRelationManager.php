<?php

namespace App\Filament\Resources\Investors\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'buyerTransactions';
    protected static ?string $title = 'Alım İşlemleri';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('transaction_date', 'desc')
            ->columns([
                TextColumn::make('transaction_date')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('property.ada')
                    ->label('Parsel')
                    ->formatStateUsing(fn ($record) => $record->property?->ada . '/' . $record->property?->parsel),

                TextColumn::make('transaction_type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn ($state) => $state === 'alim' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => $state === 'alim' ? 'Alım' : 'Satım'),

                TextColumn::make('actual_price_try')
                    ->label('Gerçek Fiyat (TRY)')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                TextColumn::make('actual_price_usd')
                    ->label('USD')
                    ->money('USD', locale: 'tr')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('actual_price_eur')
                    ->label('EUR')
                    ->money('EUR', locale: 'tr')
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
