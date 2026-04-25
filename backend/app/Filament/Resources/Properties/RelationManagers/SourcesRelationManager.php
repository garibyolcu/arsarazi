<?php

namespace App\Filament\Resources\Properties\RelationManagers;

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

class SourcesRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'sources';
    protected static ?string $title = 'Kaynaklar';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('source_name')
                ->label('Kaynak Adı / Şirketi')
                ->required()
                ->maxLength(255),

            TextInput::make('source_contact')
                ->label('İletişim Kişisi')
                ->maxLength(255),

            TextInput::make('source_phone')
                ->label('Telefon')
                ->tel()
                ->maxLength(20),

            TextInput::make('source_email')
                ->label('E-posta')
                ->email()
                ->maxLength(255),

            DatePicker::make('introduced_at')
                ->label('Tanıtım Tarihi'),

            Textarea::make('notes')
                ->label('Notlar')
                ->rows(3)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('source_name')
                    ->label('Kaynak')
                    ->searchable()
                    ->weight('semibold'),

                TextColumn::make('source_contact')
                    ->label('İletişim')
                    ->placeholder('—'),

                TextColumn::make('source_phone')
                    ->label('Telefon')
                    ->placeholder('—'),

                TextColumn::make('source_email')
                    ->label('E-posta')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('introduced_at')
                    ->label('Tanıtım')
                    ->date('d.m.Y')
                    ->placeholder('—'),

                TextColumn::make('notes')
                    ->label('Not')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()->label('Kaynak Ekle'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
