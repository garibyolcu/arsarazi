<?php

namespace App\Filament\Resources\OfficeExpenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OfficeExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Grid::make(2)->schema([
                    Select::make('expense_type')->label('Gider Türü')->options([
                        'kira' => 'Kira', 'fatura' => 'Fatura', 'maas' => 'Maaş',
                        'ekipman' => 'Ekipman', 'pazarlama' => 'Pazarlama', 'diger' => 'Diğer',
                    ])->required(),
                    DatePicker::make('expense_date')->label('Tarih')->required(),
                ]),
                Grid::make(3)->schema([
                    TextInput::make('amount_try')->label('Tutar (₺)')->numeric()->prefix('₺')->required(),
                    Select::make('currency')->label('Döviz')->options(['TRY' => '₺ TRY', 'USD' => '$ USD', 'EUR' => '€ EUR'])->default('TRY'),
                    TextInput::make('amount_original')->label('Orijinal Tutar')->numeric(),
                ]),
                Textarea::make('description')->label('Açıklama')->rows(2)->columnSpanFull(),
            ]),
        ]);
    }
}
