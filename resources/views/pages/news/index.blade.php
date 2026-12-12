@extends('layouts.site')

@section('title', 'News | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">News</div>
            <h1>Recent activities and stories of transformation.</h1>
            <p>Follow HOCAN’s work in protection, education, outreach, rescue, and community empowerment.</p>
        </div>
    </section>

    <section>
        <div class="section-inner">
            @if ($years->isNotEmpty())
                <nav class="year-chips" aria-label="Filter news by year">
                    <a href="{{ route('news.index') }}" class="year-chip {{ $year ? '' : 'active' }}">All years</a>
                    @foreach ($years as $y => $count)
                        <a href="{{ route('news.index', ['year' => $y]) }}"
                           class="year-chip {{ $year === (int) $y ? 'active' : '' }}">{{ $y }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="news-list">
                @forelse ($news as $post)
                    <article class="news-item">
                        <div class="news-thumb" aria-hidden="true">
                            @if($post->featured_image)
    <img src="{{ \Illuminate\Support\Facades\Storage::url($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async" style="width: 100%; height: 100%; object-fit: cover;">
@endif
                        </div>
                        <div>
<span class="date"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('d M Y') }}</time></span>
                            <h2 style="margin: 8px 0 10px; color: var(--purple-950);">{{ $post->title }}</h2>
                            <p class="section-copy" style="margin: 0;">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                            <a class="button button-soft" style="margin-top: 16px;" href="{{ route('news.show', $post->slug) }}">Read More</a>
                        </div>
                    </article>
                @empty
                    <p>No news articles found{{ $year ? ' for '.$year : '' }}.</p>
                @endforelse
            </div>

            {{-- Pagination Links --}}
            <div style="margin-top: 32px;">
                {{ $news->links() }}
            </div>
        </div>
    </section>
@endsection