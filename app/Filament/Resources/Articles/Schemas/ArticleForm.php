<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Get as SchemaGet;
use Filament\Schemas\Components\Utilities\Set as SchemaSet;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(150)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn(SchemaSet $set, ?string $state) =>
                        $set('slug', Str::slug((string) $state))
                    ),
                TextInput::make('slug')
                    ->label('Link Tambahan')
                    ->required()
                    ->maxLength(170)
                    ->unique(ignoreRecord: true)
                    ->prefix('/')
                    ->helperText('Link Tambahan untuk artikel.'),

                TextInput::make('excerpt')
                    ->label('Ringkasan')
                    ->maxLength(255),

                MarkdownEditor::make('content')
                    ->label('Konten (Markdown)')
                    ->fileAttachmentsDisk('public')               
                    ->fileAttachmentsDirectory('articles/attachments')
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('articles/thumbnails')
                    ->imageEditor()
                    ->helperText('Disarankan 1200×630 (OG).'),

                Toggle::make('is_published')
                    ->label('Publish?')
                    ->live(),

                DateTimePicker::make('published_at')
                    ->label('Tgl. Terbit')
                    ->seconds(false)
                    ->native(false)
                    ->visible(fn(SchemaGet $get) => (bool) $get('is_published')),

            ]);
    }
}
