<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    // List all published news on the frontend
    public function index(): View
    {
        $news = News::where('published_at', '<=', now())
                    ->orderBy('published_at', 'desc')
                    ->paginate(9);

        return view('pages.news.index', compact('news'));
    }

    // Show a single news article page. Unpublished articles must not be
    // readable by guessing their slug.
    public function show(string $slug): View
    {
        $news = News::where('slug', $slug)
                    ->where('published_at', '<=', now())
                    ->firstOrFail();

        return view('pages.news.show', compact('news'));
    }
}