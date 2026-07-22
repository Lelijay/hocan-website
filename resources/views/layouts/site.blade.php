<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HOCAN')</title>
    <meta name="description" content="@yield('description', 'Hosanna Child Advocacy Network protects girls, adolescents, and children affected by SGBV through rescue, shelter, education, and community advocacy.')">
    <style>
        :root {
            --purple-950: #241044;
            --purple-850: #3c1f70;
            --purple-700: #6036a6;
            --purple-100: #f2eafd;
            --red-600: #e51f35;
            --red-100: #ffe8ed;
            --blue-600: #168fc2;
            --blue-100: #e4f5fb;
            --ink: #24172f;
            --muted: #6d6177;
            --line: #eadff3;
            --paper: #ffffff;
            --soft: #fbf7ff;
            --cream: #fff6fa;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            letter-spacing: 0;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }

        .topbar { background: var(--purple-950); color: #f5ecff; font-size: 0.88rem; }
        .topbar-inner, .nav, .section-inner { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }
        .topbar-inner { display: flex; justify-content: space-between; gap: 18px; padding: 10px 0; flex-wrap: wrap; }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.97);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }
        .nav { display: flex; align-items: center; justify-content: space-between; min-height: 84px; gap: 24px; }
        .brand { display: flex; align-items: center; gap: 12px; min-width: 275px; }
        .brand-logo { width: 66px; height: 66px; object-fit: contain; border-radius: 6px; background: white; box-shadow: 0 10px 22px rgba(96, 54, 166, 0.14); }
        .brand strong { display: block; color: var(--purple-950); font-size: 1.15rem; }
        .brand span span { display: block; color: var(--muted); font-size: 0.78rem; margin-top: 2px; }
        .nav-links { display: flex; align-items: center; gap: 22px; color: #43304f; font-size: 0.95rem; font-weight: 650; }
        .nav-link { display: inline-flex; align-items: center; gap: 6px; padding: 30px 0; border-bottom: 3px solid transparent; }
        .nav-link:hover, .nav-link.active { border-color: var(--red-600); color: var(--purple-700); }
        .nav-group { position: relative; }
        .dropdown {
            position: absolute;
            left: 50%;
            top: calc(100% - 8px);
            transform: translateX(-50%);
            width: 320px;
            background: #12141a;
            color: white;
            border-radius: 6px;
            box-shadow: 0 18px 34px rgba(18, 20, 26, 0.25);
            opacity: 0;
            pointer-events: none;
            transition: opacity 160ms ease, top 160ms ease;
        }
        .dropdown::before {
            content: "";
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-bottom: 10px solid #12141a;
        }
        .nav-group:hover .dropdown, .nav-group:focus-within .dropdown { top: 100%; opacity: 1; pointer-events: auto; }
        .dropdown a { display: block; padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); line-height: 1.45; font-weight: 750; }
        .dropdown a:hover { background: rgba(255,255,255,0.06); color: #ffffff; }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 6px;
            font-weight: 750;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .button-primary { background: var(--red-600); color: white; box-shadow: 0 12px 22px rgba(229, 31, 53, 0.24); }
        .button-dark { background: var(--purple-700); color: white; }
        .button-soft { background: var(--purple-100); color: var(--purple-950); }

        .page-hero {
            background:
                linear-gradient(90deg, rgba(36, 16, 68, 0.94), rgba(96, 54, 166, 0.78)),
                url("https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=1800&q=80") center / cover;
            color: white;
            padding: 94px 0;
        }
        .crumb { color: #f4ddff; font-size: 0.84rem; font-weight: 800; text-transform: uppercase; margin-bottom: 14px; }
        .page-hero h1 { max-width: 760px; margin: 0; font-size: clamp(2.6rem, 5vw, 4.8rem); line-height: 1; }
        .page-hero p { max-width: 680px; margin: 22px 0 0; color: #f8efff; font-size: 1.12rem; line-height: 1.7; }

        section { padding: 76px 0; }
        .section-kicker { color: var(--red-600); font-size: 0.78rem; font-weight: 850; text-transform: uppercase; margin-bottom: 12px; }
        .section-title { margin: 0; color: var(--purple-950); font-size: clamp(2rem, 4vw, 3.3rem); line-height: 1.07; }
        .section-copy { color: var(--muted); font-size: 1.03rem; line-height: 1.8; }
        .split { display: grid; grid-template-columns: 1fr 1fr; gap: 46px; align-items: start; }
        .card-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .card { background: white; border: 1px solid var(--line); border-radius: 8px; padding: 26px; box-shadow: 0 16px 32px rgba(96, 54, 166, 0.08); }
        .card h2, .card h3 { margin: 0 0 12px; color: var(--purple-950); line-height: 1.25; }
        .card p { margin: 0; color: var(--muted); line-height: 1.7; }
        .card ul { margin: 14px 0 0; padding-left: 20px; color: var(--muted); line-height: 1.75; }
        .soft-section { background: var(--soft); }
        .feature-box { padding: 34px; background: var(--cream); border: 1px solid var(--line); border-radius: 8px; }
        .contact-form { display: grid; gap: 14px; }
        input, textarea, select { width: 100%; border: 1px solid var(--line); border-radius: 6px; padding: 13px 14px; font: inherit; color: var(--ink); background: white; }
        textarea { min-height: 130px; resize: vertical; }
        .news-list { display: grid; gap: 16px; }
        .news-item { display: grid; grid-template-columns: 170px 1fr; gap: 22px; align-items: start; background: white; border: 1px solid var(--line); border-radius: 8px; padding: 16px; }
        .news-thumb { height: 120px; border-radius: 6px; background: linear-gradient(135deg, var(--purple-100), var(--blue-100)); }
        .date { color: var(--red-600); font-size: 0.82rem; font-weight: 800; text-transform: uppercase; }

        .site-footer { background: var(--purple-950); color: #f1e7fb; padding: 62px 0 28px; }
        .footer-brand { width: 86px; height: 86px; object-fit: contain; margin-bottom: 14px; border-radius: 8px; background: white; }
        .footer-grid { display: grid; grid-template-columns: 1.2fr 0.8fr 0.8fr 1fr; gap: 34px; }
        .site-footer h3, .site-footer h4 { color: white; margin-top: 0; }
        .site-footer p, .site-footer a { color: #d8c8e7; line-height: 1.7; }
        .footer-links { display: grid; gap: 10px; }
        .copyright { margin-top: 42px; padding-top: 22px; border-top: 1px solid rgba(255, 255, 255, 0.14); color: #c9b5dd; font-size: 0.9rem; }

        @media (max-width: 980px) {
            .nav { align-items: flex-start; flex-direction: column; padding: 16px 0; }
            .nav-links { width: 100%; overflow-x: auto; gap: 16px; padding-bottom: 4px; }
            .nav-link { padding: 8px 0; }
            .dropdown { left: 0; transform: none; }
            .split, .card-grid, .footer-grid, .news-item { grid-template-columns: 1fr; }
            .news-thumb { height: 170px; }
        }
        @media (max-width: 640px) {
            .topbar-inner { display: none; }
            .brand { min-width: 0; }
            section { padding: 54px 0; }
            .page-hero { padding: 66px 0; }
        }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <span>KFA HQ Building, First Floor, Room 12, Nakuru, Kenya</span>
            <span>Telephone: +254 723 410108 | info@hocan.org</span>
        </div>
    </div>

    <header class="site-header">
        <nav class="nav" aria-label="Main navigation">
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
                        @foreach (config('hocan.projects', []) as $project)
                            <a href="{{ url('/projects/'.$project['slug']) }}">{{ $project['title'] }}</a>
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
</body>
</html>
