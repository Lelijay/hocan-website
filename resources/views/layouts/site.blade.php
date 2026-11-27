<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/hocanfavicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/hocan-logo.png') }}">
<link rel="stylesheet" href="{{ asset('css/filament/filament/site.css') }}">    
    <title>@yield('title', 'HOCAN | Hosanna Child Advocacy Network')</title>
    <meta name="description" content="@yield('description', 'Hosanna Child Advocacy Network protects girls, adolescents, and children affected by SGBV through rescue, shelter, education, and community advocacy.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Stack for page-specific CSS --}}
    @stack('styles')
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

    <script src="https://js.paystack.co/v1/inline.js"></script>
    
    {{-- Stack for page-specific JS --}}
    @stack('scripts')
    <script>
document.addEventListener('DOMContentLoaded', function () {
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