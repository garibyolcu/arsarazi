<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use App\Services\CurrencyService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PricesRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'prices';
    protected static ?string $title = 'Fiyat Geçmişi';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('effective_date')
                ->label('Tarih')
                ->required()
                ->default(now()),

            TextInput::make('price_try')
                ->label('Fiyat (TRY)')
                ->numeric()
                ->prefix('₺')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set) {
                    if (!$state) return;
                    try {
                        $currency = app(CurrencyService::class);
                        $all = $currency->convertToAll((float) $state);
                        $set('price_usd', round($all['usd'], 2));
                        $set('price_eur', round($all['eur'], 2));
                        $set('price_gold_gram', round($all['gold_gram'], 4));
                    } catch (\Throwable) {}
                }),

            TextInput::make('price_usd')
                ->label('Fiyat (USD)')
                ->numeric()
                ->prefix('$'),

            TextInput::make('price_eur')
                ->label('Fiyat (EUR)')
                ->numeric()
                ->prefix('€'),

            TextInput::make('price_gold_gram')
                ->label('Fiyat (Altın gr)')
                ->numeric()
                ->suffix('gr'),

            TextInput::make('price_per_m2_try')
                ->label('m² Fiyatı (TRY)')
                ->numeric()
                ->prefix('₺'),

            Textarea::make('notes')
                ->label('Notlar')
                ->rows(2)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('effective_date', 'desc')
            ->columns([
                TextColumn::make('effective_date')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('price_try')
                    ->label('TRY')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),

                TextColumn::make('price_usd')
                    ->label('USD')
                    ->money('USD', locale: 'tr'),

                TextColumn::make('price_eur')
                    ->label('EUR')
                    ->money('EUR', locale: 'tr'),

                TextColumn::make('price_gold_gram')
                    ->label('Altın (gr)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' gr'),

                TextColumn::make('price_per_m2_try')
                    ->label('m² Fiyatı')
                    ->money('TRY', locale: 'tr'),

                TextColumn::make('notes')
                    ->label('Not')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()->label('Fiyat Ekle'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
