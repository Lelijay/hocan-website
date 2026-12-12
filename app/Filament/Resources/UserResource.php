<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Users';

    protected static ?string $modelLabel = 'user';

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(User::class, 'email', ignoreRecord: true)
                            ->helperText('This is the address they sign in with.'),

                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->minLength(12)
                            ->rules([\Illuminate\Validation\Rules\Password::default()])
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->helperText(fn (string $operation) => $operation === 'create'
                                ? 'At least 12 characters, with upper and lower case, a number and a symbol. Tell the person to change it after their first sign-in.'
                                : 'Leave empty to keep the current password. Changing it signs them out everywhere else.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Access')
                    ->schema([
                        Toggle::make('is_admin')
                            ->label('Administrator')
                            ->helperText('Only administrators can open this panel. Everyone else is refused.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable()
                    ->copyable(),

                IconColumn::make('is_admin')
                    ->label('Administrator')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Added')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (User $record) => static::canDelete($record)),
            ]);
    }

    /**
     * Nobody may delete themselves, and the last administrator cannot be
     * removed: that would lock everyone out of the panel.
     */
    public static function canDelete(Model $record): bool
    {
        if (! $record instanceof User) {
            return false;
        }

        if (auth()->id() === $record->id) {
            return false;
        }

        return ! ($record->is_admin && static::administratorCount() <= 1);
    }

    public static function administratorCount(): int
    {
        return User::query()->where('is_admin', true)->count();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
