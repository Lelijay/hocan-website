<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Loads the six programmes that were hard coded in config/hocan.php into the
 * database, keeping their slugs so every existing link and search result still
 * resolves. Safe to run more than once: records are matched on the slug.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('hocan.projects', []) as $index => $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                [
                    'title' => $project['title'],
                    'summary' => $project['summary'] ?? null,
                    'body' => $project['body'] ?? '',
                    'items' => $project['items'] ?? [],
                    'sort_order' => $index,
                    'is_published' => true,
                ]
            );
        }
    }
}
