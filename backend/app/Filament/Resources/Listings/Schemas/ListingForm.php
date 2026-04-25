<?php

namespace App\Filament\Resources\Listings\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ListingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('İlan Bilgileri')->schema([
                Select::make('property_id')
                    ->label('Gayrimenkul')
                    ->relationship('property', 'ada')
                    ->getOptionLabelFromRecordUsing(fn ($r) => "Ada:{$r->ada} P:{$r->parsel} — {$r->district?->name}")
                    ->searchable()
                    ->required(),
                TextInput::make('title')->label('İlan Başlığı')->required()->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state, '-'))),
                TextInput::make('slug')->label('URL (slug)')->required()->maxLength(200)->unique(ignoreRecord: true),
                TextInput::make('asking_price_try')->label('Talep Fiyatı (₺)')->numeric()->prefix('₺'),
                Grid::make(2)->schema([
                    Toggle::make('is_active')->label('Aktif')->default(true),
                    Toggle::make('is_featured')->label('Öne Çıkar'),
                ]),
                DateTimePicker::make('published_at')->label('Yayın Tarihi'),
                DateTimePicker::make('expires_at')->label('Bitiş Tarihi'),
                FileUpload::make('featured_image_path')->label('Kapak Fotoğrafı')
                    ->directory('listings')->image()->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')->maxSize(10240),
                Textarea::make('excerpt')->label('Kısa Açıklama')->rows(2)->columnSpanFull(),
                RichEditor::make('description')->label('Detaylı Açıklama')->columnSpanFull(),
            ]),
        ]);
    }
}
