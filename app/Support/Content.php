<?php

namespace App\Support;

use App\Models\ContentBlock;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Reads website wording that administrators can edit.
 *
 * Every template passes the wording that is currently hard coded as the
 * default, so a fresh install with an empty table still renders exactly as it
 * did before the panel existed, and a missing key can never blank a page.
 */
class Content
{
    public static function get(string $key, string $default = ''): string
    {
        $value = self::all()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        try {
            if (! Schema::hasTable('content_blocks')) {
                return [];
            }

            return Cache::rememberForever('content.blocks', function () {
                return ContentBlock::query()->pluck('value', 'key')->all();
            });
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }
    }

    public static function flush(): void
    {
        Cache::forget('content.blocks');
    }

    /**
     * A block whose value is a list, one item per line.
     *
     * Administrators manage such a list by editing the block's text, so the
     * caller passes the defaults that ship in code and gets them back whenever
     * the block is missing or blank.
     *
     * @param  array<int, string>  $default
     * @return array<int, string>
     */
    public static function getList(string $key, array $default = []): array
    {
        $raw = self::get($key, '');

        if ($raw === '') {
            return $default;
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $items = array_values(array_filter(array_map(static fn ($line) => trim((string) $line), $lines), static fn ($line) => $line !== ''));

        return $items === [] ? $default : $items;
    }
}
