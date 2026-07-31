<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;

class NewsForm
{
    public static function schema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

            TextInput::make('slug')
                ->required(), // <--- Ensure there is a comma HERE!

            FileUpload::make('featured_image')
                ->image()
                ->disk('public')
                ->directory('news')
                ->nullable(), // <--- Ensure there is a comma HERE if another field follows!

            DateTimePicker::make('published_at')
                ->default(now()),

            RichEditor::make('content')
                ->required()
                ->columnSpanFull(),
        ];
    }
}