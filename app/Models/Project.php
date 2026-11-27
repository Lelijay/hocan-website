<?php

namespace App\Models;

use App\Support\HtmlSanitiser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'body',
        'items',
        'hero_image',
        'hero_heading',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'items' => 'array',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        // The Projects menu is cached across the site; any change to a
        // programme has to invalidate it immediately.
        static::saved(fn () => Cache::forget('nav.projects'));
        static::deleted(fn () => Cache::forget('nav.projects'));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    /**
     * Stored HTML is cleaned on the way in, so a script tag can never reach
     * the database and every page can print the body without escaping.
     */
    public function setBodyAttribute($value): void
    {
        $this->attributes['body'] = HtmlSanitiser::clean($value);
    }

    public function bodyHtml(): string
    {
        return HtmlSanitiser::clean($this->body ?? '');
    }

    public function heroUrl(): ?string
    {
        if (blank($this->hero_image)) {
            return null;
        }

        // A root-relative path keeps working on every host, and does not
        // depend on APP_URL being set correctly in production.
        return '/storage/'.ltrim((string) $this->hero_image, '/');
    }

    public function heading(): string
    {
        return $this->hero_heading ?: $this->title;
    }

    public function url(): string
    {
        return route('projects.show', $this->slug);
    }
}
