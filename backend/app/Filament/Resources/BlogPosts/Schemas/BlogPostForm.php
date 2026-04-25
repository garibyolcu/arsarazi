<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextInput::make('title')->label('Başlık')->required()->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state, '-'))),
                TextInput::make('slug')->label('URL (slug)')->required()->maxLength(200)->unique(ignoreRecord: true),
                FileUpload::make('featured_image_path')->label('Kapak Görseli')
                    ->directory('blog')->image()->maxSize(10240),
                Toggle::make('is_active')->label('Yayında')->default(true),
                DateTimePicker::make('published_at')->label('Yayın Tarihi'),
                Textarea::make('excerpt')->label('Özet')->rows(2)->columnSpanFull(),
                RichEditor::make('content')->label('İçerik')->columnSpanFull()->required(),
            ]),
        ]);
    }
}
