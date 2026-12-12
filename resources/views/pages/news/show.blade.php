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

    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        {{-- Determine Image Source --}}
        @php
            $imagePath = $news->image ?? $news->featured_image ?? $news->cover_image ?? null;
            $imageUrl = null;

            if (!empty($imagePath)) {
                if (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://'])) {
                    $imageUrl = $imagePath;
                } elseif (file_exists(public_path('storage/' . $imagePath))) {
                    $imageUrl = asset('storage/' . $imagePath);
                } elseif (file_exists(public_path($imagePath))) {
                    $imageUrl = asset($imagePath);
                }
            }
        @endphp

        {{-- Featured Image at the Top --}}
        @if($imageUrl)
            <div class="w-full h-[350px] sm:h-[450px] overflow-hidden bg-gray-100">
                <img 
                    src="{{ $imageUrl }}" 
                    alt="{{ $news->title }}" 
                    class="w-full h-full object-cover object-center"
                />
            </div>
        @else
            {{-- Clean Hero Header Fallback (when no valid image file exists on disk) --}}
            <div class="w-full h-[220px] sm:h-[300px] bg-gradient-to-r from-blue-600 to-indigo-700 flex items-center justify-center text-white px-6 text-center">
                <div class="max-w-3xl">
                    <span class="text-xs font-bold uppercase tracking-widest bg-white/20 px-3 py-1 rounded-full inline-block mb-3">
                        HOCAN News
                    </span>
                    <h2 class="text-xl sm:text-3xl font-bold opacity-95">
                        {{ $news->title }}
                    </h2>
                </div>
            </div>
        @endif

        {{-- Content Details Below the Image --}}
        <div class="p-6 sm:p-10">
            
            {{-- Metadata / Badges --}}
            <div class="flex items-center gap-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">
                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                    Article
                </span>
                @if($news->published_at)
                    <span>
                        Published {{ \Carbon\Carbon::parse($news->published_at)->format('F j, Y') }}
                    </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-2xl sm:text-4xl font-bold text-gray-900 leading-tight mb-6">
                {{ $news->title }}
            </h1>

            <hr class="border-gray-100 mb-6" />

            {{-- Article Body Text --}}
            <div class="prose max-w-none text-gray-700 leading-relaxed text-base sm:text-lg space-y-4">
                {!! $news->content !!}
            </div>

        </div>
    </article>

</div>
@endsection