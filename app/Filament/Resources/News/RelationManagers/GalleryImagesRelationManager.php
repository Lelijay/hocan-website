<?php

namespace App\Filament\Resources\News\RelationManagers;

use App\Models\GalleryImage;
use App\Support\GalleryImageProcessor;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class GalleryImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'galleryImages';

    protected static ?string $title = 'Gallery images';

    protected static ?string $modelLabel = 'photo';

    protected static ?string $pluralModelLabel = 'photos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Photo')
                    ->image()
                    ->disk('public')
                    ->directory('news-gallery')
                    ->saveUploadedFileUsing(fn ($file) => app(GalleryImageProcessor::class)->store($file))
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
                    ->required()
                    ->helperText('Up to 10 MB. A web version and a thumbnail are made automatically and location data is stripped.')
                    ->columnSpanFull(),

                TextInput::make('caption')
                    ->label('Caption')
                    ->maxLength(300)
                    ->helperText('Shown under the photo on the gallery page and in the lightbox.'),

                TextInput::make('alt')
                    ->label('Alt text')
                    ->maxLength(200)
                    ->helperText('For screen readers and search engines. Defaults to the caption.'),

                Toggle::make('is_published')
                    ->label('Visible on the website')
                    ->default(true),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->getStateUsing(fn (GalleryImage $record) => $record->thumbPath())
                    ->square(),

                TextColumn::make('caption')
                    ->label('Caption')
                    ->limit(50)
                    ->placeholder('No caption'),

                ToggleColumn::make('is_published')
                    ->label('Visible'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([
                Action::make('uploadSeveral')
                    ->label('Upload several photos')
                    ->icon('heroicon-o-photo')
                    ->modalHeading('Upload several photos')
                    ->modalSubmitActionLabel('Add photos')
                    ->schema([
                        FileUpload::make('photos')
                            ->label('Photos')
                            ->image()
                            ->multiple()
                            ->maxFiles(GalleryImage::MAX_PER_STORY)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->required()
                            ->helperText('Up to '.GalleryImage::MAX_PER_STORY.' photos per story, 10 MB each. Add captions and alt text to each photo afterwards.'),
                    ])
                    ->action(function (array $data) {
                        $news = $this->getOwnerRecord();
                        $files = array_values(Arr::wrap($data['photos'] ?? []));
                        $existing = $news->galleryImages()->count();
                        $remaining = max(0, GalleryImage::MAX_PER_STORY - $existing);

                        if ($remaining === 0) {
                            Notification::make()
                                ->danger()
                                ->title('Gallery is full')
                                ->body('This story already has '.GalleryImage::MAX_PER_STORY.' photos. Remove one before adding another.')
                                ->send();

                            return;
                        }

                        if (count($files) > $remaining) {
                            Notification::make()
                                ->danger()
                                ->title('Too many photos selected')
                                ->body('This story allows '.GalleryImage::MAX_PER_STORY.' photos; you can add '.$remaining.' more.')
                                ->send();

                            return;
                        }

                        $processor = app(GalleryImageProcessor::class);
                        $added = 0;

                        try {
                            foreach ($files as $file) {
                                $path = $processor->store($file);
                                $news->galleryImages()->create(['image' => $path]);
                                $added++;
                            }
                        } catch (ValidationException $exception) {
                            Notification::make()
                                ->danger()
                                ->title('Could not add every photo')
                                ->body(collect($exception->errors())->flatten()->first())
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->success()
                            ->title($added === 1 ? 'Photo added' : $added.' photos added')
                            ->send();
                    }),

                CreateAction::make()->label('Add one photo'),
            ])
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
}
