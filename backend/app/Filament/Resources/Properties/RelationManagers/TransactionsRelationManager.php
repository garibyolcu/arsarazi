<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'transactions';
    protected static ?string $title = 'İşlem Geçmişi';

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

                TextColumn::make('transaction_type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn ($state) => $state === 'alim' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => $state === 'alim' ? 'Alım' : 'Satım'),

                TextColumn::make('actual_price_try')
                    ->label('Gerçek Fiyat')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                TextColumn::make('deed_price_try')
                    ->label('Tapu Fiyatı')
                    ->money('TRY', locale: 'tr'),

                TextColumn::make('buyer.first_name')
                    ->label('Alıcı')
                    ->formatStateUsing(fn ($record) => $record->buyer?->full_name ?? $record->buyer_name_manual ?? '—'),

                TextColumn::make('seller.first_name')
                    ->label('Satıcı')
                    ->formatStateUsing(fn ($record) => $record->seller?->full_name ?? $record->seller_name_manual ?? '—'),

                TextColumn::make('handledBy.name')
                    ->label('Danışman')
                    ->placeholder('—'),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
