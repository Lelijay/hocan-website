<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Page-text blocks for the news gallery. insertOrIgnore keeps this safe where
 * an administrator has already edited or seeded any of these keys.
 */
return new class extends Migration
{
    private array $keys = ['news.gallery.kicker', 'news.gallery.title', 'news.gallery.intro'];

    public function up(): void
    {
        $now = now();

        DB::table('content_blocks')->insertOrIgnore([
            [
                'key' => 'news.gallery.kicker',
                'value' => 'Photo gallery',
                'label' => 'News: gallery small label',
                'group' => 'News page',
                'type' => 'text',
                'sort_order' => 900,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'news.gallery.title',
                'value' => 'Gallery',
                'label' => 'News: gallery heading',
                'group' => 'News page',
                'type' => 'text',
                'sort_order' => 901,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'news.gallery.intro',
                'value' => '',
                'label' => 'News: gallery introduction (optional)',
                'group' => 'News page',
                'type' => 'textarea',
                'sort_order' => 902,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('content_blocks')->whereIn('key', $this->keys)->delete();
    }
};
