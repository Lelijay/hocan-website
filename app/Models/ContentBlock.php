<?php

namespace App\Models;

use App\Support\Content;
use App\Support\HtmlSanitiser;
use Illuminate\Database\Eloquent\Model;

/**
 * A single editable piece of website wording.
 *
 * The keys are defined in code and seeded; administrators change the value,
 * never the key, so a rename in the panel can never break a template.
 */
class ContentBlock extends Model
{
    protected $fillable = ['key', 'value', 'label', 'group', 'type', 'sort_order'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Content::flush());
        static::deleted(fn () => Content::flush());
    }

    public function isRichText(): bool
    {
        return $this->type === 'richtext';
    }

    /**
     * Rich text is cleaned before it is stored; plain text is escaped by Blade
     * at print time, so it is kept exactly as typed.
     */
    public function setValueAttribute($value): void
    {
        $this->attributes['value'] = $this->isRichText()
            ? HtmlSanitiser::clean($value)
            : $value;
    }

    public function safeValue(): string
    {
        return $this->isRichText()
            ? HtmlSanitiser::clean((string) $this->value)
            : (string) $this->value;
    }
}
