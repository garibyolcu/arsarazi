<?php

namespace App\Filament\Resources\Properties\Schemas;

use App\Models\District;
use App\Models\Neighborhood;
use App\Models\Province;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()->tabs([
                    Tab::make('Genel Bilgiler')->schema([
                        Section::make('Parsel Bilgileri')->schema([
                            Grid::make(3)->schema([
                                TextInput::make('ada')->label('Ada')->maxLength(50),
                                TextInput::make('parsel')->label('Parsel')->maxLength(50),
                                TextInput::make('area_m2')->label('Alan (m²)')->numeric()->suffix('m²'),
                            ]),
                            TextInput::make('parcel_query_url')
                                ->label('Parsel Sorgulama Linki')
                                ->url()
                                ->columnSpanFull()
                                ->placeholder('https://parselsorgu.tkgm.gov.tr/...'),
                        ]),
                        Section::make('Konum Bilgileri')->schema([
                            Grid::make(3)->schema([
                                Select::make('province_id')
                                    ->label('İl')
                                    ->relationship('province', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(fn ($set) => $set('district_id', null)),
                                Select::make('district_id')
                                    ->label('İlçe')
                                    ->options(fn (Get $get) => District::where('province_id', $get('province_id'))->pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn ($set) => $set('neighborhood_id', null)),
                                Select::make('neighborhood_id')
                                    ->label('Mahalle')
                                    ->options(fn (Get $get) => Neighborhood::where('district_id', $get('district_id'))->pluck('name', 'id'))
                                    ->searchable(),
                            ]),
                        ]),
                        Section::make('Gayrimenkul Detayları')->schema([
                            Grid::make(2)->schema([
                                Select::make('property_type')
                                    ->label('Cinsi')
                                    ->options([
                                        'arsa' => 'Arsa',
                                        'tarla' => 'Tarla',
                                        'bina' => 'Bina',
                                        'daire' => 'Daire',
                                        'dükkan' => 'Dükkan',
                                        'depo' => 'Depo',
                                        'villa' => 'Villa',
                                        'diğer' => 'Diğer',
                                    ])
                                    ->required(),
                                Select::make('source_type')
                                    ->label('Kaynak Tipi')
                                    ->options([
                                        'oz_portfoy' => 'Öz Portföy',
                                        'harici' => 'Harici',
                                    ])
                                    ->required(),
                            ]),
                            Grid::make(2)->schema([
                                Select::make('portfolio_status')
                                    ->label('Portföy Durumu')
                                    ->options([
                                        'aktif' => 'Aktif',
                                        'potansiyel' => 'Potansiyel',
                                        'sadece_data' => 'Sadece Veri',
                                        'satildi' => 'Satıldı',
                                    ])
                                    ->required(),
                                Toggle::make('is_published')
                                    ->label('Sitede Yayınla')
                                    ->helperText('Açıksa ilan public sitede görünür'),
                            ]),
                            Textarea::make('description')
                                ->label('Açıklama')
                                ->rows(4)
                                ->columnSpanFull(),
                        ]),
                    ]),

                    Tab::make('İmar Bilgileri')->schema([
                        Section::make()->schema([
                            Select::make('zoning_status')
                                ->label('İmar Durumu')
                                ->options([
                                    'imarsiz' => 'İmarsız',
                                    'imarlı' => 'İmarlı',
                                    'belirsiz' => 'Belirsiz',
                                ])
                                ->live()
                                ->required(),
                            Grid::make(2)->schema([
                                TextInput::make('zoning_details.kat_adedi')->label('Kat Adedi')->numeric(),
                                TextInput::make('zoning_details.taks')->label('TAKS')->numeric(),
                                TextInput::make('zoning_details.kaks')->label('KAKS/Emsal')->numeric(),
                                TextInput::make('zoning_details.yapi_nizami')->label('Yapı Nizamı'),
                                TextInput::make('zoning_details.kullanim_amaci')->label('Kullanım Amacı'),
                                TextInput::make('zoning_details.parsel_m2')->label('İmar Parseli m²')->numeric(),
                                TextInput::make('zoning_details.cephe')->label('Cephe (m)')->numeric(),
                                TextInput::make('zoning_details.derinlik')->label('Derinlik (m)')->numeric(),
                            ]),
                            Textarea::make('zoning_details.notlar')->label('İmar Notları')->rows(3),
                        ]),
                    ]),

                    Tab::make('Medya')->schema([
                        Section::make()->schema([
                            FileUpload::make('media_uploads')
                                ->label('Resim / Video / 360° Yükle')
                                ->multiple()
                                ->image()
                                ->directory('properties/media')
                                ->visibility('public')
                                ->maxSize(51200)
                                ->helperText('Desteklenen formatlar: JPG, PNG, WEBP, MP4'),
                        ]),
                    ]),
                ])->columnSpanFull(),
            ]);
    }
}
