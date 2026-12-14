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

if (! function_exists('content_list')) {
    /**
     * An editable list, one item per line in the panel.
     *
     * Usage in a template:  @foreach (content_list('donations.funds', ['General fund']) as $fund)
     *
     * @param  array<int, string>  $default
     * @return array<int, string>
     */
    function content_list(string $key, array $default = []): array
    {
        return \App\Support\Content::getList($key, $default);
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
