<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'published_at',
        'featured_image',
        'content',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Deleting a story removes its gallery photos (and their files).
        static::deleting(function (News $news) {
            foreach ($news->galleryImages()->get() as $photo) {
                $photo->delete();
            }
        });
    }

    public function galleryImages()
    {
        return $this->hasMany(GalleryImage::class);
    }
}