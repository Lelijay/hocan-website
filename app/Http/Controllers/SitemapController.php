<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Project;
use Illuminate\Http\Response;

/**
 * A single sitemap of everything that should be indexed.
 *
 * The domain was previously serving injected gambling content, so the search
 * engines hold stale pages for it. A clean, current sitemap is what tells them
 * what the site actually contains now.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('news.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('contact.show'), 'priority' => '0.6', 'changefreq' => 'yearly'],
            ['loc' => route('donations.donation-form'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ]);

        foreach (Project::published()->ordered()->get(['slug', 'updated_at']) as $project) {
            $urls->push([
                'loc' => route('projects.show', $project->slug),
                'lastmod' => $project->updated_at?->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ]);
        }

        foreach (News::where('published_at', '<=', now())->orderByDesc('published_at')->get(['slug', 'published_at']) as $article) {
            $urls->push([
                'loc' => route('news.show', $article->slug),
                'lastmod' => $article->published_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'yearly',
            ]);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . "</loc>\n";

            if (! empty($entry['lastmod'])) {
                $xml .= '    <lastmod>' . $entry['lastmod'] . "</lastmod>\n";
            }

            $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
