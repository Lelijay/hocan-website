<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BoardMember extends Model
{
    protected $fillable = [
        'name',
        'role',
        'bio',
        'photo',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function photoUrl(): ?string
    {
        if (blank($this->photo)) {
            return null;
        }

        // Root-relative so it works on any host without depending on APP_URL.
        return '/storage/'.ltrim((string) $this->photo, '/');
    }

    /**
     * Initials for members without a photo: "Dr. Jane Wanjiku" -> "JW".
     */
    public function initials(): string
    {
        $titles = ['dr', 'prof', 'mr', 'mrs', 'ms', 'eng', 'hon', 'rev', 'pastor', 'bishop'];

        $parts = array_values(array_filter(preg_split('/\s+/', trim((string) $this->name)) ?: []));
        $names = array_values(array_filter(
            $parts,
            static fn (string $part): bool => ! in_array(strtolower(rtrim($part, '.')), $titles, true)
        ));
        $names = $names === [] ? $parts : $names;

        if ($names === []) {
            return '?';
        }

        $first = mb_strtoupper(mb_substr($names[0], 0, 1));
        $last = count($names) > 1 ? mb_strtoupper(mb_substr($names[count($names) - 1], 0, 1)) : '';

        return $first.$last;
    }
}
