@extends('layouts.site')

@section('title', $news->title.' - Gallery | HOCAN')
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

    {{-- The news article on top --}}
    @include('pages.news._article', ['news' => $news])

    {{-- The gallery below the article --}}
    @php $galleryIntro = content('news.gallery.intro', ''); @endphp
    <section class="news-gallery-section" id="gallery" aria-labelledby="gallery-heading">
        <div class="section-kicker">{{ content('news.gallery.kicker', 'Photo gallery') }}</div>
        <h2 id="gallery-heading" class="section-title gallery-heading">
            {{ content('news.gallery.title', 'Gallery') }}
            <span class="gallery-count">{{ $photos->count() }} {{ \Illuminate\Support\Str::plural('photo', $photos->count()) }}</span>
        </h2>
        @if($galleryIntro !== '')
            <p class="gallery-intro">{{ $galleryIntro }}</p>
        @endif

        <div class="gallery-grid">
            @foreach($photos as $photo)
                <a href="{{ $photo->url() }}"
                   class="gallery-thumb"
                   data-gallery-thumb
                   data-index="{{ $loop->index }}"
                   aria-label="Open photo {{ $loop->iteration }} of {{ $photos->count() }}{{ filled($photo->caption) ? ': '.$photo->caption : '' }}">
                    <img src="{{ $photo->thumbUrl() }}"
                         srcset="{{ $photo->thumbUrl() }} 480w, {{ $photo->url() }} 1600w"
                         sizes="(max-width: 700px) 50vw, (max-width: 1024px) 33vw, 25vw"
                         alt="{{ $photo->altText($news->title) }}"
                         width="480" height="480" loading="lazy" decoding="async">
                    @if(filled($photo->caption))
                        <span class="gallery-caption">{{ $photo->caption }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    <div class="mt-8">
        <a href="{{ route('news.show', $news->slug) }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">
            &larr; Back to the article
        </a>
    </div>
</div>

{{-- Lightbox viewer --}}
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo gallery viewer" hidden>
    <div class="lightbox-scrim" data-lightbox-close></div>
    <div class="lightbox-dialog">
        <button type="button" class="lightbox-close" data-lightbox-close aria-label="Close gallery">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
        <button type="button" class="lightbox-nav lightbox-prev" id="lightbox-prev" aria-label="Previous photo">
            <i data-lucide="chevron-left" aria-hidden="true"></i>
        </button>
        <figure class="lightbox-figure">
            <img id="lightbox-img" class="lightbox-img" src="" alt="" draggable="false">
            <figcaption class="lightbox-meta">
                <span id="lightbox-caption" class="lightbox-caption-text"></span>
                <span id="lightbox-counter" class="lightbox-counter" aria-live="polite"></span>
            </figcaption>
        </figure>
        <button type="button" class="lightbox-nav lightbox-next" id="lightbox-next" aria-label="Next photo">
            <i data-lucide="chevron-right" aria-hidden="true"></i>
        </button>
        <div class="lightbox-strip" id="lightbox-strip" aria-label="Photographs in this gallery"></div>
    </div>
</div>

<script type="application/json" id="gallery-data">{!! json_encode($photos->map(fn ($p) => ['full' => $p->url(), 'thumb' => $p->thumbUrl(), 'caption' => (string) $p->caption, 'alt' => $p->altText($news->title)])->values()->all(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

<style>
    .news-gallery-section { margin-top: 36px; }
    .gallery-heading { display: flex; align-items: baseline; gap: 14px; flex-wrap: wrap; }
    .gallery-count { font-size: 0.9rem; font-weight: 700; color: var(--muted); letter-spacing: 0.01em; }
    .gallery-intro { margin: 14px 0 0; max-width: 720px; color: var(--muted); line-height: 1.7; }
    .gallery-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-top: 24px; }
    .gallery-thumb { position: relative; display: block; aspect-ratio: 1 / 1; border-radius: 12px; overflow: hidden; background: var(--soft); border: 1px solid var(--line); }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.25s cubic-bezier(.2,.8,.2,1); }
    .gallery-thumb:hover img { transform: scale(1.04); }
    .gallery-thumb:focus-visible { outline: 3px solid var(--purple-700); outline-offset: 3px; }
    .gallery-caption { position: absolute; left: 0; right: 0; bottom: 0; padding: 26px 12px 10px; background: linear-gradient(180deg, rgba(20, 8, 35, 0) 0%, rgba(20, 8, 35, 0.82) 100%); color: #ffffff; font-size: 0.8rem; font-weight: 600; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    @media (max-width: 1024px) { .gallery-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 700px) { .gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } }

    body.lightbox-open { overflow: hidden; }
    body.lightbox-open .site-header { filter: saturate(0.4) brightness(0.7); }
    body.lightbox-open footer { filter: saturate(0.4) brightness(0.7); }

    .lightbox[hidden] { display: none; }
    .lightbox { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 68px 16px 16px; }
    .lightbox-scrim { position: absolute; inset: 0; background: rgba(12, 6, 24, 0.93); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .lightbox-dialog { position: relative; width: min(1100px, 96vw); max-height: 100%; display: flex; flex-direction: column; align-items: center; gap: 14px; }
    @keyframes lb-in { from { opacity: 0; transform: scale(0.94); } to { opacity: 1; transform: scale(1); } }
    .lightbox:not([hidden]) .lightbox-dialog { animation: lb-in 0.28s cubic-bezier(.2,.8,.2,1) both; }
    .lightbox-figure { position: relative; margin: 0; width: 100%; display: flex; flex-direction: column; align-items: center; gap: 12px; }
    .lightbox-img { max-width: 100%; max-height: min(70vh, 760px); width: auto; height: auto; border-radius: 10px; background: #180a2b; box-shadow: 0 26px 60px rgba(0, 0, 0, 0.55); object-fit: contain; transition: opacity 0.16s ease, filter 0.16s ease; will-change: opacity, filter; }
    .lightbox-img.is-swapping { opacity: 0; filter: blur(6px); }
    .lightbox-meta { display: flex; flex-direction: column; align-items: center; gap: 4px; text-align: center; min-height: 3.2em; }
    .lightbox-caption-text { color: #f4ecff; font-size: 0.98rem; line-height: 1.45; max-width: 70ch; }
    .lightbox-counter { color: #c9b6e6; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.04em; font-variant-numeric: tabular-nums; }
    .lightbox-close { position: fixed; top: 14px; right: 14px; width: 48px; height: 48px; border-radius: 50%; border: 0; background: rgba(255, 255, 255, 0.16); color: #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 2002; }
    .lightbox-close:hover { background: rgba(255, 255, 255, 0.26); }
    .lightbox-close svg, .lightbox-nav svg { width: 24px; height: 24px; }
    .lightbox-nav { position: absolute; top: 36%; width: 48px; height: 48px; border-radius: 50%; border: 0; background: rgba(14, 6, 28, 0.6); color: #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 2001; -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .lightbox-nav:hover { background: rgba(14, 6, 28, 0.85); }
    .lightbox-prev { left: 4px; }
    .lightbox-next { right: 4px; }
    .lightbox-close:focus-visible, .lightbox-nav:focus-visible, .lightbox-dot:focus-visible { outline: 3px solid #ffffff; outline-offset: 2px; }
    .lightbox-strip { display: flex; gap: 8px; overflow-x: auto; max-width: 100%; padding: 4px 2px 6px; scrollbar-width: thin; }
    .lightbox-dot { flex: 0 0 auto; width: 68px; height: 50px; border-radius: 8px; overflow: hidden; border: 2px solid transparent; padding: 0; background: #1d1033; cursor: pointer; opacity: 0.62; transition: opacity 0.15s ease; }
    .lightbox-dot img { width: 100%; height: 100%; object-fit: cover; }
    .lightbox-dot[aria-current="true"] { border-color: #ffffff; opacity: 1; }
    .lightbox-dot:hover { opacity: 1; }

    @media (min-width: 1240px) {
        .lightbox-prev { left: -64px; }
        .lightbox-next { right: -64px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .gallery-thumb img, .lightbox-img, .lightbox-dot { transition: none; }
        .gallery-thumb:hover img { transform: none; }
        .lightbox-img.is-swapping { opacity: 1; filter: none; }
        .lightbox:not([hidden]) .lightbox-dialog { animation: none; }
    }
</style>

<script>
(function () {
    var dataNode = document.getElementById('gallery-data');
    var box = document.getElementById('lightbox');
    if (!dataNode || !box) return;

    var photos = [];
    try { photos = JSON.parse(dataNode.textContent || '[]'); } catch (e) { photos = []; }
    if (!photos.length) return;

    var img = document.getElementById('lightbox-img');
    var caption = document.getElementById('lightbox-caption');
    var counter = document.getElementById('lightbox-counter');
    var strip = document.getElementById('lightbox-strip');
    var prevBtn = document.getElementById('lightbox-prev');
    var nextBtn = document.getElementById('lightbox-next');
    var closeBtn = box.querySelector('.lightbox-close');
    var dialog = box.querySelector('.lightbox-dialog');
    var thumbs = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-thumb]'));
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var index = 0;
    var lastTrigger = null;

    photos.forEach(function (p, i) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'lightbox-dot';
        b.setAttribute('aria-label', 'Photo ' + (i + 1));
        var im = document.createElement('img');
        im.src = p.thumb; im.alt = ''; im.loading = 'lazy';
        b.appendChild(im);
        b.addEventListener('click', function () { go(i); });
        strip.appendChild(b);
    });
    var dots = Array.prototype.slice.call(strip.children);

    function preload(i) {
        var p = photos[(i + photos.length) % photos.length];
        var im = new Image(); im.src = p.full;
    }

    // Metadata changes immediately so the counter never lags behind a click.
    function paintMeta() {
        var p = photos[index];
        caption.textContent = p.caption || '';
        counter.textContent = (index + 1) + ' / ' + photos.length;
        img.alt = p.alt || '';
        dots.forEach(function (d, i) { d.setAttribute('aria-current', i === index ? 'true' : 'false'); });
        if (dots[index] && dots[index].scrollIntoView) dots[index].scrollIntoView({ block: 'nearest', inline: 'center' });
        preload(index + 1); preload(index - 1);
    }

    function showImage(full, instant) {
        if (instant) { img.src = full; return; }
        img.classList.add('is-swapping');
        var loader = new Image();
        var swapped = false;
        var done = function () {
            if (swapped) return;
            swapped = true;
            img.src = full;
            window.setTimeout(function () { img.classList.remove('is-swapping'); }, 30);
        };
        loader.onload = done;
        loader.onerror = done;
        loader.src = full;
        window.setTimeout(function () { img.classList.remove('is-swapping'); }, 1800);
    }

    function go(i) {
        var next = (i + photos.length) % photos.length;
        if (next === index) return;
        index = next;
        paintMeta();
        showImage(photos[index].full, reduced);
    }

    function open(i, trigger) {
        index = i;
        lastTrigger = trigger || null;
        document.body.classList.add('lightbox-open');
        box.hidden = false;
        paintMeta();
        showImage(photos[index].full, true);
        closeBtn.focus();
    }

    function close() {
        box.hidden = true;
        document.body.classList.remove('lightbox-open');
        img.removeAttribute('src');
        if (lastTrigger) lastTrigger.focus();
    }

    thumbs.forEach(function (t) {
        t.addEventListener('click', function (e) {
            e.preventDefault();
            open(parseInt(t.getAttribute('data-index') || '0', 10), t);
        });
    });
    prevBtn.addEventListener('click', function () { go(index - 1); });
    nextBtn.addEventListener('click', function () { go(index + 1); });
    Array.prototype.slice.call(box.querySelectorAll('[data-lightbox-close]')).forEach(function (el) {
        el.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (e) {
        if (box.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'ArrowLeft') { e.preventDefault(); go(index - 1); }
        else if (e.key === 'ArrowRight') { e.preventDefault(); go(index + 1); }
        else if (e.key === 'Tab') {
            var focusables = [closeBtn, prevBtn, nextBtn].concat(dots).filter(function (el) { return el.offsetParent !== null; });
            if (!focusables.length) return;
            var first = focusables[0], last = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    var touchX = null;
    dialog.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; }, { passive: true });
    dialog.addEventListener('touchend', function (e) {
        if (touchX === null) return;
        var dx = e.changedTouches[0].clientX - touchX;
        touchX = null;
        if (Math.abs(dx) > 44) go(dx < 0 ? index + 1 : index - 1);
    }, { passive: true });
})();
</script>
@endsection
