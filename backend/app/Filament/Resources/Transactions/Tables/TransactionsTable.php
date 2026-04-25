<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transaction_date')->label('Tarih')->date('d.m.Y')->sortable(),
                TextColumn::make('property.ada')->label('Ada/Parsel')
                    ->formatStateUsing(fn ($state, $record) => "Ada:{$record->property?->ada} P:{$record->property?->parsel}")
                    ->searchable(),
                TextColumn::make('transaction_type')->label('Tip')->badge()
                    ->color(fn ($state) => $state === 'alim' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($state) => $state === 'alim' ? 'Alım' : 'Satım'),
                TextColumn::make('actual_price_try')->label('Gerçek Fiyat (₺)')->money('TRY')->sortable(),
                TextColumn::make('deed_price_try')->label('Tapu Fiyatı (₺)')->money('TRY')->toggleable(),
                TextColumn::make('buyer.first_name')->label('Alıcı')
                    ->formatStateUsing(fn ($state, $record) => $record->buyer?->full_name ?? $record->buyer_name_manual ?? '-'),
                TextColumn::make('seller.first_name')->label('Satıcı')
                    ->formatStateUsing(fn ($state, $record) => $record->seller?->full_name ?? $record->seller_name_manual ?? '-'),
                TextColumn::make('handledBy.name')->label('Danışman'),
            ])
            ->defaultSort('transaction_date', 'desc')
            ->filters([
                SelectFilter::make('transaction_type')->label('Tip')->options(['alim' => 'Alım', 'satim' => 'Satım']),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
