<?php

namespace App\Filament\Resources\Investors\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvestorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Kişisel Bilgiler')->schema([
                Grid::make(2)->schema([
                    TextInput::make('first_name')->label('Ad')->required()->maxLength(100),
                    TextInput::make('last_name')->label('Soyad')->required()->maxLength(100),
                ]),
                Grid::make(3)->schema([
                    TextInput::make('national_id')->label('TC Kimlik No')->length(11)->unique(ignoreRecord: true),
                    TextInput::make('phone')->label('Telefon')->tel()->maxLength(20),
                    TextInput::make('email')->label('E-Posta')->email(),
                ]),
                Textarea::make('address')->label('Adres')->rows(2)->columnSpanFull(),
                Textarea::make('notes')->label('Notlar')->rows(2)->columnSpanFull(),
            ]),
        ]);
    }
}
