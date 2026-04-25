<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('İşlem Bilgileri')->schema([
                Grid::make(2)->schema([
                    Select::make('property_id')
                        ->label('Gayrimenkul')
                        ->relationship('property', 'ada')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "Ada:{$record->ada} Parsel:{$record->parsel} — {$record->district?->name}")
                        ->searchable()
                        ->required(),
                    Select::make('transaction_type')
                        ->label('İşlem Tipi')
                        ->options(['alim' => 'Alım', 'satim' => 'Satım'])
                        ->required(),
                ]),
                Grid::make(2)->schema([
                    DatePicker::make('transaction_date')->label('İşlem Tarihi')->required(),
                    Select::make('handled_by')->label('Sorumlu Danışman')
                        ->relationship('handledBy', 'name'),
                ]),
            ]),
            Section::make('Alıcı & Satıcı')->schema([
                Grid::make(2)->schema([
                    Select::make('buyer_investor_id')->label('Alıcı (Yatırımcı)')->relationship('buyer', 'first_name')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r?->full_name ?? '')->searchable()->nullable(),
                    TextInput::make('buyer_name_manual')->label('Alıcı Adı (Manuel)')->helperText('Sistemde kayıtlı değilse'),
                ]),
                Grid::make(2)->schema([
                    Select::make('seller_investor_id')->label('Satıcı (Yatırımcı)')->relationship('seller', 'first_name')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r?->full_name ?? '')->searchable()->nullable(),
                    TextInput::make('seller_name_manual')->label('Satıcı Adı (Manuel)')->helperText('Sistemde kayıtlı değilse'),
                ]),
            ]),
            Section::make('Fiyat Bilgileri')->schema([
                Grid::make(2)->schema([
                    TextInput::make('actual_price_try')->label('Gerçek Fiyat (₺)')->numeric()->prefix('₺'),
                    TextInput::make('deed_price_try')->label('Tapu Fiyatı (₺)')->numeric()->prefix('₺')
                        ->helperText('Tapuda gösterilen fiyat'),
                ]),
                Grid::make(3)->schema([
                    TextInput::make('actual_price_usd')->label('Dolar ($)')->numeric()->prefix('$')->readOnly(),
                    TextInput::make('actual_price_eur')->label('Euro (€)')->numeric()->prefix('€')->readOnly(),
                    TextInput::make('actual_price_gold')->label('Altın (gr)')->numeric()->readOnly(),
                ]),
            ]),
            Section::make('Masraflar')->schema([
                Repeater::make('expenses')
                    ->relationship()
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('expense_type')->label('Masraf Türü')->options([
                                'tapu_harci' => 'Tapu Harcı', 'kdv' => 'KDV',
                                'belediye_vergisi' => 'Belediye Vergisi', 'komisyon' => 'Komisyon',
                                'noter' => 'Noter', 'diger' => 'Diğer',
                            ])->required(),
                            TextInput::make('amount_try')->label('Tutar (₺)')->numeric()->prefix('₺')->required(),
                            TextInput::make('paid_to')->label('Ödenen Kurum/Kişi'),
                        ]),
                        Textarea::make('description')->label('Açıklama')->rows(1),
                    ])
                    ->addActionLabel('Masraf Ekle')
                    ->collapsible(),
            ]),
            Textarea::make('notes')->label('Notlar')->rows(3)->columnSpanFull(),
        ]);
    }
}
