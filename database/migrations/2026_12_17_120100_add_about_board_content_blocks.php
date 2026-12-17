<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Wording blocks for the new Board of Directors section on the About page.
 * insertOrIgnore keeps this safe on a database where an administrator has
 * already edited (or seeded) any of these keys.
 */
return new class extends Migration
{
    private array $keys = ['about.board.kicker', 'about.board.title', 'about.board.intro'];

    public function up(): void
    {
        $now = now();

        DB::table('content_blocks')->insertOrIgnore([
            [
                'key' => 'about.board.kicker',
                'value' => 'Governance',
                'label' => 'About: Board section (small label)',
                'group' => 'About page',
                'type' => 'text',
                'sort_order' => 900,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'about.board.title',
                'value' => 'Board of Directors',
                'label' => 'About: Board section heading',
                'group' => 'About page',
                'type' => 'text',
                'sort_order' => 901,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'about.board.intro',
                'value' => '',
                'label' => 'About: Board introduction (optional)',
                'group' => 'About page',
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
