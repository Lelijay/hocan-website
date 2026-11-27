<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContentBlockResource\Pages;
use App\Models\ContentBlock;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Wording that lives in the templates.
 *
 * Blocks are defined in code and seeded, so there is no create or delete here:
 * an administrator edits the value of a known key, never invents a key that no
 * template reads.
 */
class ContentBlockResource extends Resource
{
    protected static ?string $model = ContentBlock::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Page text';

    protected static ?string $modelLabel = 'text';

    protected static ?string $pluralModelLabel = 'page text';

    protected static ?string $recordTitleAttribute = 'label';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('What this text is')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('group')
                    ->label('Page')
                    ->disabled()
                    ->dehydrated(false),

                Textarea::make('value')
                    ->label('Text')
                    ->rows(6)
                    ->columnSpanFull()
                    ->visible(fn (ContentBlock $record) => ! $record->isRichText()),

                RichEditor::make('value')
                    ->label('Text')
                    ->columnSpanFull()
                    ->visible(fn (ContentBlock $record) => $record->isRichText()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group')
                    ->label('Page')
                    ->badge()
                    ->sortable(),

                TextColumn::make('label')
                    ->label('Text')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('value')
                    ->label('Current wording')
                    ->limit(70)
                    ->toggleable(),

                TextColumn::make('updated_at')
                    ->label('Last changed')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label('Page')
                    ->options(fn () => ContentBlock::query()->distinct()->orderBy('group')->pluck('group', 'group')->all()),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContentBlocks::route('/'),
            'edit' => Pages\EditContentBlock::route('/{record}/edit'),
        ];
    }
}
