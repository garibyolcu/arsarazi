<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Belge Bilgileri')->schema([
                Grid::make(2)->schema([
                    TextInput::make('title')->label('Başlık')->required()->maxLength(200),
                    Select::make('document_type')
                        ->label('Belge Tipi')
                        ->options([
                            'tapu' => 'Tapu',
                            'vekaletname' => 'Vekaletname',
                            'sozlesme' => 'Sözleşme',
                            'makbuz' => 'Makbuz',
                            'sablon' => 'Şablon',
                            'diger' => 'Diğer',
                        ])
                        ->required()
                        ->live(),
                ]),
                Grid::make(3)->schema([
                    Select::make('property_id')->label('Gayrimenkul')
                        ->relationship('property', 'ada')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r ? "Ada:{$r->ada} P:{$r->parsel}" : '')
                        ->searchable()->nullable(),
                    Select::make('investor_id')->label('Yatırımcı')
                        ->relationship('investor', 'first_name')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r?->full_name ?? '')
                        ->searchable()->nullable(),
                    Select::make('transaction_id')->label('İşlem')
                        ->relationship('transaction', 'id')
                        ->getOptionLabelFromRecordUsing(fn ($r) => "{$r->transaction_date?->format('d.m.Y')} — {$r->transaction_type}")
                        ->searchable()->nullable(),
                ]),
                Toggle::make('is_template')->label('Şablon mu?')->helperText('Şablon belgeler doldurulmaya hazır formatlardır'),
                FileUpload::make('file_path')
                    ->label('Dosya (PDF / Resim)')
                    ->directory('documents')
                    ->visibility('private')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(20480),
            ]),
            Section::make('Metadata (Belge İçeriği)')->schema([
                // Tapu metadata
                Grid::make(2)->schema([
                    TextInput::make('metadata.malik_adi')->label('Malik Adı')
                        ->visible(fn (Get $get) => $get('document_type') === 'tapu'),
                    TextInput::make('metadata.edinim_tarihi')->label('Edinim Tarihi')
                        ->visible(fn (Get $get) => $get('document_type') === 'tapu'),
                    TextInput::make('metadata.yuzolcumu')->label('Yüzölçümü')
                        ->visible(fn (Get $get) => $get('document_type') === 'tapu'),
                    TextInput::make('metadata.cilt_no')->label('Cilt No')
                        ->visible(fn (Get $get) => $get('document_type') === 'tapu'),
                ]),
                // Vekaletname metadata
                Grid::make(2)->schema([
                    TextInput::make('metadata.vekil_veren_ad')->label('Vekil Veren Ad Soyad')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.vekil_veren_tc')->label('Vekil Veren TC')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.vekil_ad')->label('Vekil Ad Soyad')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.vekil_tc')->label('Vekil TC')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.vekaletname_tarihi')->label('Vekaletname Tarihi')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.gecerlilik_tarihi')->label('Geçerlilik Tarihi')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                    TextInput::make('metadata.noter')->label('Noter Bilgisi')
                        ->visible(fn (Get $get) => $get('document_type') === 'vekaletname'),
                ]),
            ]),
            Textarea::make('notes')->label('Notlar')->rows(2)->columnSpanFull(),
        ]);
    }
}
