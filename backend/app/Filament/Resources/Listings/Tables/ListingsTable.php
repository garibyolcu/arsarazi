<?php

namespace App\Filament\Resources\Listings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class ListingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('featured_image_path')
                    ->label('')
                    ->disk('public')
                    ->height(48)
                    ->width(64),

                TextColumn::make('title')
                    ->label('İlan Başlığı')
                    ->searchable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('property.ada')
                    ->label('Parsel')
                    ->formatStateUsing(fn ($record) => $record->property
                        ? "Ada:{$record->property->ada} / P:{$record->property->parsel}"
                        : '—'
                    ),

                TextColumn::make('asking_price_try')
                    ->label('Talep Fiyatı')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                IconColumn::make('is_featured')
                    ->label('Öne Çıkan')
                    ->boolean(),

                TextColumn::make('published_at')
                    ->label('Yayın Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->placeholder('Yayınlanmadı'),

                TextColumn::make('view_count')
                    ->label('Görüntülenme')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Durum')
                    ->options([1 => 'Aktif', 0 => 'Pasif']),
                SelectFilter::make('is_featured')
                    ->label('Öne Çıkan')
                    ->options([1 => 'Evet', 0 => 'Hayır']),
            ])
            ->recordActions([
                Action::make('toggle_active')
                    ->label(fn ($record) => $record->is_active ? 'Kaldır' : 'Yayınla')
                    ->icon(fn ($record) => $record->is_active ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color(fn ($record) => $record->is_active ? 'warning' : 'success')
                    ->action(function ($record) {
                        $record->is_active = !$record->is_active;
                        if ($record->is_active && !$record->published_at) {
                            $record->published_at = Carbon::now();
                        }
                        $record->save();
                    }),
                Action::make('toggle_featured')
                    ->label(fn ($record) => $record->is_featured ? 'Çıkar' : 'Öne Çıkar')
                    ->icon('heroicon-o-star')
                    ->color(fn ($record) => $record->is_featured ? 'gray' : 'warning')
                    ->action(fn ($record) => $record->update(['is_featured' => !$record->is_featured])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
