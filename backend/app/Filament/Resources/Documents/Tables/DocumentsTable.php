<?php

namespace App\Filament\Resources\Documents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Başlık')->searchable()->sortable(),
                TextColumn::make('document_type')->label('Tip')->badge()->color('info'),
                TextColumn::make('property.ada')->label('Ada/Parsel')
                    ->formatStateUsing(fn ($state, $r) => $r->property ? "Ada:{$r->property->ada} P:{$r->property->parsel}" : '-'),
                TextColumn::make('investor.first_name')->label('Yatırımcı')
                    ->formatStateUsing(fn ($s, $r) => $r->investor?->full_name ?? '-'),
                IconColumn::make('is_template')->label('Şablon')->boolean(),
                TextColumn::make('created_at')->label('Tarih')->date('d.m.Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('document_type')->label('Tip')->options([
                    'tapu' => 'Tapu', 'vekaletname' => 'Vekaletname', 'sozlesme' => 'Sözleşme',
                    'makbuz' => 'Makbuz', 'sablon' => 'Şablon', 'diger' => 'Diğer',
                ]),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
