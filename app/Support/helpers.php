<?php

if (! function_exists('content')) {
    /**
     * Wording that an administrator can edit in the panel.
     *
     * Usage in a template:  {{ content('about.hero.title', 'Fallback wording') }}
     */
    function content(string $key, string $default = ''): string
    {
        return \App\Support\Content::get($key, $default);
    }
}

if (! function_exists('rich_content')) {
    /**
     * Sanitised HTML written by an administrator, ready to print unescaped.
     */
    function rich_content(string $key, string $default = ''): string
    {
        $raw = \App\Support\Content::get($key, $default);

        return \App\Support\HtmlSanitiser::clean($raw);
    }
}
