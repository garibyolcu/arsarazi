<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use App\Models\Investor;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OwnershipsRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'ownerships';
    protected static ?string $title = 'Hissedarlar';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('investor_id')
                ->label('Yatırımcı')
                ->options(fn () => Investor::orderBy('first_name')->get()->mapWithKeys(fn ($i) => [$i->id => $i->full_name . ' (' . $i->national_id . ')']))
                ->searchable()
                ->required(),

            Select::make('ownership_type')
                ->label('Sahiplik Türü')
                ->options([
                    'tam' => 'Tam Mülkiyet',
                    'hisseli' => 'Hisseli Mülkiyet',
                ])
                ->required()
                ->default('tam'),

            TextInput::make('share_percentage')
                ->label('Pay (%)')
                ->numeric()
                ->minValue(0.01)
                ->maxValue(100)
                ->suffix('%')
                ->required()
                ->default(100),

            DatePicker::make('acquired_date')
                ->label('Edinim Tarihi'),

            DatePicker::make('released_date')
                ->label('Çıkış Tarihi'),

            Textarea::make('notes')
                ->label('Notlar')
                ->rows(2)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('investor.first_name')
                    ->label('Yatırımcı')
                    ->formatStateUsing(fn ($record) => $record->investor?->full_name)
                    ->searchable(),

                TextColumn::make('investor.national_id')
                    ->label('TC Kimlik')
                    ->toggleable(),

                TextColumn::make('share_percentage')
                    ->label('Pay')
                    ->suffix('%')
                    ->numeric(decimalPlaces: 2),

                TextColumn::make('ownership_type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn ($state) => $state === 'tam' ? 'success' : 'info')
                    ->formatStateUsing(fn ($state) => $state === 'tam' ? 'Tam' : 'Hisseli'),

                TextColumn::make('acquired_date')
                    ->label('Edinim')
                    ->date('d.m.Y'),

                TextColumn::make('released_date')
                    ->label('Çıkış')
                    ->date('d.m.Y')
                    ->placeholder('—'),
            ])
            ->headerActions([
                CreateAction::make()->label('Hissedar Ekle'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
