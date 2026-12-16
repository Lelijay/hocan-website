<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/hocanfavicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/hocan-logo.png') }}">
<link rel="stylesheet" href="{{ asset('css/filament/filament/site.css') }}">    
    <title>@yield('title', 'HOCAN | Hosanna Child Advocacy Network')</title>
    <meta name="description" content="@yield('description', 'Hosanna Child Advocacy Network protects girls, adolescents, and children affected by SGBV through rescue, shelter, education, and community advocacy.')">

    {{-- Link previews on WhatsApp and Facebook read these. --}}
    <meta property="og:site_name" content="HOCAN">
    <meta property="og:type" content="@yield('og_type', 'website')">
    @hasSection('og_title')
        <meta property="og:title" content="@yield('og_title')">
    @else
        <meta property="og:title" content="@yield('title', 'HOCAN | Hosanna Child Advocacy Network')">
    @endif
    <meta property="og:description" content="@yield('og_description', 'Rescue, shelter, education and advocacy for girls and children in Nakuru County, Kenya.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/hocan-logo.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url()->current() }}">


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Stack for page-specific CSS --}}
    @stack('styles')

    <style>
        /* Newsletter strip and year filter: small, page-level styles that do
           not need a full asset build. */
        .newsletter-strip {
            display: flex; gap: 24px; align-items: center; justify-content: space-between;
            flex-wrap: wrap; padding: 4px 0 26px; margin-bottom: 26px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
        }
        .newsletter-strip h3 { margin: 0 0 4px; font-size: 1.12rem; color: #fff; }
        .newsletter-strip p { margin: 0; color: rgba(255, 255, 255, 0.72); font-size: 0.92rem; max-width: 46ch; }
        .newsletter-strip form { display: flex; gap: 8px; flex-wrap: wrap; }
        .newsletter-strip input[type="email"] {
            min-width: 250px; padding: 12px 14px; border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.08); color: #fff;
        }
        .newsletter-strip input[type="email"]::placeholder { color: rgba(255, 255, 255, 0.6); }
        .hp-field { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; opacity: 0; }
        .newsletter-note { font-size: 0.9rem; margin: 6px 0 0; color: #e3d8f6; }
        .newsletter-error { color: #ffb4b4; }

        .year-chips { display: flex; gap: 8px; flex-wrap: wrap; margin: 0 0 22px; }
        .year-chip {
            padding: 7px 14px; border-radius: 999px; text-decoration: none;
            border: 1px solid #ded7e8; color: #3f2a63; font-size: 0.9rem; font-weight: 600;
        }
        .year-chip:hover { background: #f3eefb; }
        .year-chip.active { background: #2f1a4f; border-color: #2f1a4f; color: #fff; }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <span>KFA HQ Building, First Floor, Room 12, Nakuru, Kenya</span>
            <span>Telephone: +254 720 550 035 | info@hocan.org</span>
        </div>
    </div>

    <header class="site-header">
        <nav class="nav" aria-label="Main navigation">
            <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
    <span></span>
    <span></span>
    <span></span>
</button>
            <a class="brand" href="{{ url('/') }}">
                <img class="brand-logo" src="{{ asset('images/hocan-logo.png') }}" alt="HOCAN logo">
                <span>
                    <strong>HOCAN</strong>
                    <span>Hosanna Child Advocacy Network</span>
                </span>
            </a>
            <div class="nav-links">
                <a class="nav-link" href="{{ url('/') }}">Home</a>
                <div class="nav-group">
                    <a class="nav-link" href="{{ url('/about') }}">About ▾</a>
                    <div class="dropdown">
                        <a href="{{ url('/about') }}">About HOCAN</a>
                        <a href="{{ url('/about#ceo') }}">A Word From The CEO</a>
                    </div>
                </div>
                <div class="nav-group">
                    <a class="nav-link" href="{{ url('/projects') }}">Projects ▾</a>
                    <div class="dropdown">
                        @foreach ($navProjects ?? [] as $navProject)
                            <a href="{{ route('projects.show', $navProject->slug) }}">{{ $navProject->title }}</a>
                        @endforeach
                    </div>
                </div>
                <a class="nav-link" href="{{ url('/news') }}">News</a>
                <a class="nav-link" href="{{ url('/contact') }}">Contact</a>
            </div>
            <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Donate</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="section-inner">
            <div class="newsletter-strip">
                <div>
                    <h3>One update a month</h3>
                    <p>Short stories from the centre and where your giving went. No spam, unsubscribe any time.</p>
                </div>
                <form method="POST" action="{{ route('newsletter.store') }}">
                    @csrf
                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="email" name="newsletter_email" required placeholder="Your email address" aria-label="Email address">
                    <button type="submit" class="button button-accent">Subscribe</button>
                </form>
            </div>
            @if (session('newsletter_status'))
                <p class="newsletter-note">{{ session('newsletter_status') }}</p>
            @endif
            @error('newsletter_email')
                <p class="newsletter-note newsletter-error">{{ $message }}</p>
            @enderror

            <div class="footer-grid">
                <div>
                    <img class="footer-brand" src="{{ asset('images/hocan-logo.png') }}" alt="HOCAN logo">
                    <h3>HOCAN</h3>
                    <p>Hosanna Child Advocacy Network exists to rescue, protect, and empower girls, adolescents, women, and vulnerable families.</p>
                </div>
                <div>
                    <h4>Explore</h4>
                    <div class="footer-links">
                        <a href="{{ url('/about') }}">About HOCAN</a>
                        <a href="{{ url('/projects') }}">Projects</a>
                        <a href="{{ url('/news') }}">News</a>
                        <a href="{{ url('/donations/donation-form') }}">Donate</a>
                    </div>
                </div>
                <div>
                    <h4>Programs</h4>
                    <div class="footer-links">
                        <a href="{{ url('/projects/child-protection-program') }}">Child Protection</a>
                        <a href="{{ url('/projects/sgbv-vac-awareness-prevention') }}">SGBV Rescue Centre</a>
                        <a href="{{ url('/projects/women-empowerment-program') }}">Women Empowerment</a>
                        <a href="{{ url('/projects/education-support-for-sgbv-vac-victims') }}">Education Support</a>
                    </div>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p>KFA HQ Building, First Floor, Room 12<br>P.O. Box 13200-20100<br>Nakuru, Kenya</p>
                    <p>USA Office: 6737 N. Milburn Ave, Ste 160 PMB62, Fresno, CA 93722<br>+1 559 779 0005</p>
                </div>
            </div>
            <div class="copyright">Copyright &copy; {{ date('Y') }} HOCAN. All rights reserved.</div>
        </div>
    </footer>

    {{-- Stack for page-specific JS --}}
    <script src="{{ asset('vendor/lucide/lucide.min.js') }}" defer></script>
    @stack('scripts')
    <script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    const navGroups = document.querySelectorAll('.nav-group');

    // Hamburger open/close
    navToggle.addEventListener('click', function () {
        const isOpen = navLinks.classList.toggle('open');
        navToggle.classList.toggle('open', isOpen);
        navToggle.setAttribute('aria-expanded', isOpen);
    });

    // Accordion dropdowns (About / Projects)
    navGroups.forEach(function (group) {
        const trigger = group.querySelector(':scope > a');

        trigger.addEventListener('click', function (e) {
            if (window.matchMedia('(max-width: 980px)').matches) {
                e.preventDefault();

                navGroups.forEach(function (g) {
                    if (g !== group) g.classList.remove('open');
                });

                group.classList.toggle('open');
            }
        });
    });

    // Close everything when a plain link (Home, News, Contact) is tapped
    navLinks.querySelectorAll('a.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.matchMedia('(max-width: 980px)').matches) {
                navLinks.classList.remove('open');
                navToggle.classList.remove('open');
                navToggle.setAttribute('aria-expanded', false);
            }
        });
    });

    // Close menu if tapping outside
    document.addEventListener('click', function (e) {
        if (window.matchMedia('(max-width: 980px)').matches &&
            !e.target.closest('.nav-links') &&
            !e.target.closest('.nav-toggle')) {
            navLinks.classList.remove('open');
            navToggle.classList.remove('open');
            navGroups.forEach(function (g) { g.classList.remove('open'); });
        }
    });
});
</script>
</body>
</html>