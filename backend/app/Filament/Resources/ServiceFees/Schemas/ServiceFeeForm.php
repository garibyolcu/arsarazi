<?php

namespace App\Filament\Resources\ServiceFees\Schemas;

use App\Models\Investor;
use App\Models\Transaction;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServiceFeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('transaction_id')
                ->label('İşlem')
                ->options(fn () => Transaction::with('property')
                    ->latest('transaction_date')
                    ->get()
                    ->mapWithKeys(fn ($t) => [
                        $t->id => ($t->property?->ada . '/' . $t->property?->parsel)
                            . ' — ' . ($t->transaction_type === 'alim' ? 'Alım' : 'Satım')
                            . ' (' . $t->transaction_date?->format('d.m.Y') . ')'
                    ])
                )
                ->searchable()
                ->nullable(),

            Select::make('investor_id')
                ->label('Yatırımcı (Ödeyen)')
                ->options(fn () => Investor::orderBy('first_name')
                    ->get()
                    ->mapWithKeys(fn ($i) => [$i->id => $i->full_name . ' (' . $i->national_id . ')'])
                )
                ->searchable()
                ->nullable(),

            Select::make('received_by')
                ->label('Tahsil Eden Danışman')
                ->options(fn () => User::whereIn('role', ['admin', 'consultant'])
                    ->orderBy('name')
                    ->pluck('name', 'id')
                )
                ->searchable()
                ->nullable(),

            DatePicker::make('paid_at')
                ->label('Ödeme Tarihi')
                ->required()
                ->default(now()),

            TextInput::make('amount_try')
                ->label('Tutar (TRY)')
                ->numeric()
                ->prefix('₺')
                ->required(),

            Select::make('currency')
                ->label('Orijinal Döviz')
                ->options(['TRY' => '₺ TRY', 'USD' => '$ USD', 'EUR' => '€ EUR'])
                ->default('TRY'),

            TextInput::make('amount_original')
                ->label('Orijinal Tutar')
                ->numeric()
                ->nullable(),

            Textarea::make('notes')
                ->label('Notlar')
                ->rows(2)
                ->columnSpanFull(),
        ])->columns(2);
    }
}
