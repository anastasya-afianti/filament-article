<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;


class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Thumb')
                    ->state(
                        fn($record) => $record->thumbnail
                            ? asset('storage/' . $record->thumbnail)
                            : null
                    )
                    ->square()
                    ->imageSize(48),

                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(40)
                    ->searchable()
                    ->sortable(),

                // TextColumn::make('content')
                //     ->label('Konten')
                //     ->limit(50),
                // // ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('slug')
                    ->label('Link Tambahan')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_published')
                    ->label('Publish')
                    ->boolean(),

                TextColumn::make('published_at')
                    ->label('Terbit')
                    ->dateTime('d M Y H:i')
                    ->since()
                    ->sortable(),
            ])

            ->defaultSort('id', 'desc')
            ->filters([])
            ->recordActions([
                // EditAction::make(),
                ViewAction::make()
                    ->label('Lihat')
                    ->schema([
                        ImageEntry::make('thumbnail')
                            ->state(
                                fn($record) => $record->thumbnail
                                    ? asset('storage/' . $record->thumbnail)
                                    : null
                            )
                            ->hidden(fn($record) => ! $record->thumbnail),

                        TextEntry::make('title')
                            ->weight('bold')
                            ->size('lg'),

                        TextEntry::make('published_at')
                            ->dateTime('d M Y H:i'),

                        // <= ini full markdown
                        TextEntry::make('content')
                            ->markdown()
                            ->columnSpanFull(),
                    ]),
                EditAction::make(),
                DeleteAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
