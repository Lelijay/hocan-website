<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    // List published news, optionally narrowed to one year.
    public function index(Request $request): View
    {
        $year = $request->integer('year');

        $news = News::withCount(['galleryImages as gallery_count' => fn ($query) => $query->where('is_published', true)])
                    ->where('published_at', '<=', now())
                    ->when($year, fn ($query) => $query->whereYear('published_at', $year))
                    ->orderBy('published_at', 'desc')
                    ->paginate(9)
                    ->withQueryString();

        // Grouped in PHP: the table is small and YEAR() is not portable to the
        // SQLite database used by the test suite.
        $years = News::whereNotNull('published_at')
            ->get(['published_at'])
            ->groupBy(fn (News $post) => $post->published_at->year)
            ->map(fn ($posts) => $posts->count())
            ->sortKeysDesc();

        return view('pages.news.index', compact('news', 'years', 'year'));
    }

    // Show a single news article page. Unpublished articles must not be
    // readable by guessing their slug.
    public function show(string $slug): View
    {
        $news = News::where('slug', $slug)
                    ->where('published_at', '<=', now())
                    ->firstOrFail();

        $galleryCount = $news->galleryImages()->published()->count();

        return view('pages.news.show', compact('news', 'galleryCount'));
    }

    // The gallery page: the news article on top, its photo gallery below,
    // exactly like a social post with photos. An empty gallery goes back to
    // the article.
    public function gallery(string $slug): View|\Illuminate\Http\RedirectResponse
    {
        $news = News::where('slug', $slug)
                    ->where('published_at', '<=', now())
                    ->firstOrFail();

        $photos = $news->galleryImages()->published()->ordered()->get();

        if ($photos->isEmpty()) {
            return redirect()->route('news.show', $news->slug);
        }

        return view('pages.news.gallery', compact('news', 'photos'));
    }
}
