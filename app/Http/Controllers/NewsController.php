<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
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

    // Show a single news article page
    public function show(string $slug): View
    {
        $news = News::where('slug', $slug)->firstOrFail();

        return view('pages.news.show', compact('news'));
    }
}