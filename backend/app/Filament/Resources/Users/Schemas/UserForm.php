<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Ad Soyad')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('E-posta')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('password')
                ->label('Şifre')
                ->password()
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $operation) => $operation === 'create')
                ->minLength(8),

            Select::make('role')
                ->label('Rol')
                ->options([
                    'admin' => 'Admin',
                    'consultant' => 'Danışman',
                    'customer' => 'Müşteri',
                ])
                ->required()
                ->default('consultant'),

            TextInput::make('phone')
                ->label('Telefon')
                ->tel()
                ->maxLength(20),

            TextInput::make('national_id')
                ->label('TC Kimlik No')
                ->maxLength(11),
        ])->columns(2);
    }
}
