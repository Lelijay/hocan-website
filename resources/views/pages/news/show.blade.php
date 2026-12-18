@extends('layouts.site')

@section('title', $news->title.' | HOCAN')
@section('og_type', 'article')
@section('og_title', $news->title)
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 160))

@section('content')
<div class="container mx-auto py-8 px-4 max-w-5xl">

    {{-- Back Link --}}
    <div class="mb-6">
        <a href="{{ route('news.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">
            &larr; Back to News
        </a>
    </div>

    @include('pages.news._article', ['news' => $news])

    @if(($galleryCount ?? 0) > 0)
        <div class="news-gallery-cta">
            <a class="button button-dark news-gallery-cta-btn" href="{{ route('news.gallery', $news->slug) }}">
                <i data-lucide="images" aria-hidden="true"></i>
                <span>View gallery ({{ $galleryCount }})</span>
            </a>
        </div>
    @endif

</div>

<style>
    .news-gallery-cta { display: flex; justify-content: center; margin-top: 22px; }
    .news-gallery-cta-btn { display: inline-flex; align-items: center; gap: 10px; min-height: 48px; padding: 0 26px; width: auto; }
    .news-gallery-cta-btn svg { width: 18px; height: 18px; flex: none; }
</style>
@endsection
