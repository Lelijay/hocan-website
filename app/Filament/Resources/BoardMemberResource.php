<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BoardMemberResource\Pages;
use App\Models\BoardMember;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BoardMemberResource extends Resource
{
    protected static ?string $model = BoardMember::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Board members';

    protected static ?string $modelLabel = 'board member';

    protected static ?string $pluralModelLabel = 'board members';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Board member')
                    ->description('Shown on the About page, just below the Word From The CEO.')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(150),

                        TextInput::make('role')
                            ->label('Role on the board')
                            ->required()
                            ->maxLength(120)
                            ->placeholder('e.g. Chairperson')
                            ->helperText('Shown under the name, e.g. Chairperson, Treasurer, Board Member.'),

                        FileUpload::make('photo')
                            ->label('Portrait photo')
                            ->image()
                            ->disk('public')
                            ->directory('board')
                            ->imageEditor()
                            ->helperText('A square or portrait photo works best. Leave empty and the card shows the person\'s initials instead.')
                            ->columnSpanFull(),

                        Textarea::make('bio')
                            ->label('Short bio (optional)')
                            ->rows(3)
                            ->maxLength(400)
                            ->helperText('One or two sentences. Leave empty to show name and role only.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Display')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Visible on the website')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Order on the page')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first. You can also drag rows in the list.'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->searchable(),

                ToggleColumn::make('is_published')
                    ->label('Visible'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBoardMembers::route('/'),
            'create' => Pages\CreateBoardMember::route('/create'),
            'edit' => Pages\EditBoardMember::route('/{record}/edit'),
        ];
    }
}
