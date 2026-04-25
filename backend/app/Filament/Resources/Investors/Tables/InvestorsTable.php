<?php

namespace App\Filament\Resources\Investors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvestorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Ad Soyad')->searchable(['first_name', 'last_name'])->sortable('last_name'),
                TextColumn::make('national_id')->label('TC Kimlik')->searchable(),
                TextColumn::make('phone')->label('Telefon'),
                TextColumn::make('email')->label('E-Posta')->toggleable(),
                TextColumn::make('ownerships_count')->counts('ownerships')->label('Mülk Sayısı')->sortable(),
                TextColumn::make('created_at')->label('Kayıt Tarihi')->date('d.m.Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('last_name')
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
