<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaRelationManager extends RelationManager
{
    protected static bool $isLazy = false;
    protected static string $relationship = 'media';
    protected static ?string $title = 'Medya';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('Tür')
                ->options([
                    'image' => 'Fotoğraf',
                    'video' => 'Video',
                    'tour_360' => '360° Tur',
                ])
                ->required()
                ->default('image')
                ->live(),

            TextInput::make('sort_order')
                ->label('Sıra')
                ->numeric()
                ->default(0),

            FileUpload::make('path')
                ->label('Dosya')
                ->directory('properties/media')
                ->image()
                ->imagePreviewHeight('200')
                ->maxSize(10240)
                ->columnSpanFull(),

            TextInput::make('caption')
                ->label('Açıklama / Başlık')
                ->maxLength(255)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('path')
                    ->label('Önizleme')
                    ->disk('public')
                    ->height(60)
                    ->width(80),

                TextColumn::make('type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'image' => 'success',
                        'video' => 'warning',
                        'tour_360' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'image' => 'Fotoğraf',
                        'video' => 'Video',
                        'tour_360' => '360° Tur',
                        default => $state,
                    }),

                TextColumn::make('caption')
                    ->label('Açıklama')
                    ->placeholder('—')
                    ->limit(40),

                TextColumn::make('sort_order')
                    ->label('Sıra')
                    ->numeric()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Medya Ekle'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}
