<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class GalleryImage extends Model
{
    public const MAX_PER_STORY = 20;

    protected $fillable = [
        'news_id',
        'image',
        'caption',
        'alt',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (GalleryImage $photo) {
            if (static::where('news_id', $photo->news_id)->count() >= self::MAX_PER_STORY) {
                throw ValidationException::withMessages([
                    'image' => 'This story already has '.self::MAX_PER_STORY.' photos. Remove one before adding another.',
                ]);
            }

            if ($photo->sort_order === null) {
                $photo->sort_order = (int) static::where('news_id', $photo->news_id)->max('sort_order') + 1;
            }
        });

        static::deleted(fn (GalleryImage $photo) => $photo->deleteFiles());
    }

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Root-relative URLs keep working on any host without depending on APP_URL.
     */
    public function url(): string
    {
        return '/storage/'.ltrim((string) $this->image, '/');
    }

    public function thumbPath(): string
    {
        $dir = pathinfo((string) $this->image, PATHINFO_DIRNAME);
        $name = pathinfo((string) $this->image, PATHINFO_FILENAME);
        $ext = pathinfo((string) $this->image, PATHINFO_EXTENSION);

        $prefix = in_array($dir, ['', '.'], true) ? '' : $dir.'/';

        return $prefix.'thumbs/'.$name.'.'.$ext;
    }

    public function thumbUrl(): string
    {
        return '/storage/'.ltrim($this->thumbPath(), '/');
    }

    public function altText(string $fallback = ''): string
    {
        return trim((string) ($this->alt ?: $this->caption ?: $fallback));
    }

    public function deleteFiles(): void
    {
        $disk = Storage::disk('public');

        foreach ([$this->image, $this->thumbPath()] as $path) {
            if (filled($path) && $disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }
}
