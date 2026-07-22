<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HOCAN | Transforming Lives. Restoring Hope.</title>
    <meta name="description" content="Hosanna Child Advocacy Network protects girls, adolescents, and children affected by SGBV through rescue, shelter, education, and community advocacy.">
    <link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>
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

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            letter-spacing: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .topbar {
            background: var(--purple-950);
            color: #f5ecff;
            font-size: 0.88rem;
        }

        .topbar-inner,
        .nav {
    width: 100%;
    padding: 0 60px;
}

        .topbar-inner {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 10px 0;
            flex-wrap: wrap;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 78px;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 275px;
        }

        .brand-logo {
            width: 66px;
            height: 66px;
            object-fit: contain;
            border-radius: 6px;
            background: white;
            box-shadow: 0 10px 22px rgba(96, 54, 166, 0.14);
        }

        .brand strong {
            display: block;
            color: var(--purple-950);
            font-size: 1.15rem;
        }

        .brand span {
            display: block;
            color: var(--muted);
            font-size: 0.78rem;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            color: #43304f;
            font-size: 0.95rem;
            font-weight: 650;
        }

        .nav-links a {
            padding: 28px 0;
            border-bottom: 3px solid transparent;
        }

        .nav-links a:hover {
            border-color: var(--red-600);
            color: var(--purple-700);
        }

        .nav-group {
            position: relative;
        }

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

        .nav-group:hover .dropdown,
        .nav-group:focus-within .dropdown {
            top: 100%;
            opacity: 1;
            pointer-events: auto;
        }

        .dropdown a {
            display: block;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            line-height: 1.45;
            font-weight: 750;
        }

        .dropdown a:hover {
            background: rgba(255, 255, 255, 0.06);
            color: white;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 6px;
            font-weight: 750;
            border: 1px solid transparent;
            transition: transform 150ms ease, box-shadow 150ms ease, background 150ms ease;
            white-space: nowrap;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button-primary {
            background: var(--red-600);
            color: white;
            box-shadow: 0 12px 22px rgba(229, 31, 53, 0.24);
        }

        .button-dark {
            background: var(--purple-700);
            color: white;
        }

        .button-outline {
            background: white;
            border-color: rgba(255, 255, 255, 0.6);
            color: var(--purple-950);
        }

        .hero {
            min-height: 690px;
            display: grid;
            align-items: end;
            background:
                linear-gradient(90deg, rgba(36, 16, 68, 0.96) 0%, rgba(60, 31, 112, 0.82) 48%, rgba(22, 143, 194, 0.2) 100%),
                url("https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=1800&q=80") center / cover;
            color: white;
        }

        .hero-inner {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 86px 0 54px;
        }
        .hero-slider {
    position: relative;
}.hero-inner h1 {
    max-width: 840px;
    margin: 0;
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    line-height: 1.05;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.hero-inner p {
    max-width: 620px;
    color: #ede2f7;
    font-size: clamp(1.05rem, 1.8vw, 1.25rem);
    line-height: 1.65;
    margin: 24px 0 36px;
}

.hero-slide {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    color: white;
}

/* Dark overlay for readability */
.hero-slide::before {
    content: "";

    position: absolute;
    inset: 0;

    background: linear-gradient(
        90deg,
        rgba(24, 10, 46, 0.92) 0%,
        rgba(36, 16, 68, 0.75) 50%,
        rgba(22, 143, 194, 0.15) 100%
    );

    z-index: 2;
}

/* Ripple Effect */
.hero-slide::after {
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    border-radius: 50%;

    background: rgba(255,255,255,.12);

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    left: 20%;
    top: 15%;

    transform: scale(0);

    opacity: 0;

    z-index: 2;
}

.swiper-slide-active::after {
    animation: rippleReveal 1.8s ease forwards;
}

@keyframes rippleReveal {

    0% {
        transform: scale(0);
        opacity: .8;
    }

    100% {
        transform: scale(8);
        opacity: 0;
    }
}

.slide1 .slide-bg {
    background-image: url('{{ asset("images/slider1.jpg") }}');
}

.slide2 .slide-bg {
    background-image: url('{{ asset("images/slider2.jpg") }}');
}

.slide3 .slide-bg {
    background-image: url('{{ asset("images/slider3.jpg") }}');
}

.slide4 .slide-bg {
    background-image: url('{{ asset("images/slider4.jpg") }}');
}

.slide5 .slide-bg {
    background-image: url('{{ asset("images/slider5.jpg") }}');
}

.slide6 .slide-bg {
    background-image: url('{{ asset("images/slider6.jpg") }}');
}
.hero-slide {
    position: relative;
    overflow: hidden;
}

/* .slide-bg {
    position: absolute;
    inset: 0;

    background-size: cover;
    background-position: center;

    z-index: 1;

    transform: scale(1);

    transition: transform 8s ease;
} */

/* .swiper-slide-active .slide-bg {
    transform: scale(1.15);
} */
 .slide-bg {
    position: absolute;
    inset: 0;

    background-size: cover;
    background-position: center;

    z-index: 1;

    transform: scale(1);

    transition: transform 8s ease;
}

.hero-inner {
    position: relative;
    z-index: 5;
}

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: #f7eefe;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.78rem;
        }

        .eyebrow::before {
            content: "";
            width: 38px;
            height: 3px;
            background: var(--red-600);
            border-radius: 99px;
        }

        .hero h1 {
            max-width: 790px;
            margin: 0;
            font-size: clamp(2.7rem, 6vw, 5.8rem);
            line-height: 0.98;
            letter-spacing: 0;
        }

        .hero p {
            max-width: 680px;
            color: #f8f1ff;
            font-size: clamp(1.04rem, 2vw, 1.25rem);
            line-height: 1.72;
            margin: 24px 0 34px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-panel {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 70px;
            background: rgba(255, 255, 255, 0.96);
            color: var(--ink);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 24px 44px rgba(0, 0, 0, 0.2);
        }

        .metric {
            padding: 24px;
            border-right: 1px solid var(--line);
        }

        .metric:last-child {
            border-right: 0;
        }

        .metric strong {
            display: block;
            color: var(--purple-700);
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            line-height: 1;
        }

        .metric span {
            display: block;
            color: var(--muted);
            margin-top: 8px;
            font-size: 0.93rem;
            line-height: 1.4;
        }

        section {
            padding: 86px 0;
        }

        .section-kicker {
            color: var(--red-600);
            font-size: 0.78rem;
            font-weight: 850;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            margin: 0;
            color: var(--purple-950);
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.05;
            letter-spacing: 0;
        }

        .section-copy {
            color: var(--muted);
            font-size: 1.03rem;
            line-height: 1.8;
        }
        .section-inner{
    max-width:1200px;
    margin:auto;
    padding:0 30px;
}
        .split {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 54px;
    align-items: center;
}
.split {
    grid-template-columns: 1.15fr 1fr; /* photos get more room now */
}

.photo-stack-wrap {
    position: relative;
}

.photo-stack img:first-child {
    aspect-ratio: 3 / 4;
}

.photo-stack img:last-child {
    aspect-ratio: 1 / 1.3;
    margin-bottom: 0;
}

.stat-badge {
    position: absolute;
    bottom: -24px;
    left: 24px;
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 18px 22px;
    box-shadow: 0 16px 34px rgba(96, 54, 166, 0.18);
}

.stat-badge strong {
    display: block;
    color: var(--purple-700);
    font-size: 1.8rem;
    line-height: 1;
}

.stat-badge span {
    display: block;
    color: var(--muted);
    font-size: 0.85rem;
    margin-top: 4px;
}

        .photo-stack {
            display: grid;
            grid-template-columns: 1fr 0.72fr;
            gap: 16px;
            align-items: end;
        }

        .photo-stack img {
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 20px 40px rgba(96, 54, 166, 0.14);
        }

        .photo-stack img:first-child {
            aspect-ratio: 4 / 5;
        }

        .photo-stack img:last-child {
            aspect-ratio: 1 / 1.18;
            margin-bottom: 36px;
        }

        .pill-list {
            display: grid;
            gap: 12px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .pill-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .check {
            display: grid;
            place-items: center;
            flex: 0 0 24px;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: var(--purple-700);
            color: white;
            font-size: 0.82rem;
            font-weight: 900;
        }

        .programs {
            background: var(--soft);
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 36px;
            margin-bottom: 34px;
        }

        .section-head p {
            max-width: 500px;
            margin: 0;
        }

        .program-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .program-card,
        .news-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 16px 32px rgba(96, 54, 166, 0.08);
        }

        .program-card {
            min-height: 265px;
            padding: 28px;
            display: flex;
            flex-direction: column;
        }

        .program-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: var(--purple-100);
            color: var(--purple-700);
            font-size: 1.32rem;
            font-weight: 900;
        }

        .program-card h3,
        .news-card h3 {
            margin: 22px 0 12px;
            color: var(--purple-950);
            font-size: 1.22rem;
            line-height: 1.22;
        }

        .program-card p,
        .news-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .program-card a {
            margin-top: auto;
            color: var(--purple-700);
            font-weight: 800;
            padding-top: 18px;
        }

        .rescue {
            background:
                linear-gradient(90deg, rgba(229, 31, 53, 0.9), rgba(60, 31, 112, 0.92)),
                url("https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=1600&q=80") center / cover;
            color: white;
            padding: 72px 0;
        }

        .rescue .section-title,
        .rescue .section-copy {
            color: white;
        }

        .rescue-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 36px;
            align-items: center;
        }

        .news-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 18px;
        }

        .news-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .news-card:first-child img {
            height: 310px;
        }

        .news-body {
            padding: 24px;
        }

        .date {
            color: var(--red-600);
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .donate {
            background: var(--cream);
        }

        .donate-box {
            display: grid;
            grid-template-columns: 1fr 0.85fr;
            gap: 36px;
            align-items: center;
            padding: 42px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 18px 38px rgba(96, 54, 166, 0.1);
        }

        .donate-options {
            display: grid;
            gap: 12px;
        }

        .donate-option {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 17px 18px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: var(--soft);
            font-weight: 750;
        }

        .site-footer {
            background: var(--purple-950);
            color: #f1e7fb;
            padding: 62px 0 28px;
        }

        .footer-brand {
            width: 86px;
            height: 86px;
            object-fit: contain;
            margin-bottom: 14px;
            border-radius: 8px;
            background: white;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr 1fr;
            gap: 34px;
        }

        .site-footer h3,
        .site-footer h4 {
            color: white;
            margin-top: 0;
        }

        .site-footer p,
        .site-footer a {
            color: #d8c8e7;
            line-height: 1.7;
        }

        .footer-links {
            display: grid;
            gap: 10px;
        }

        .copyright {
            margin-top: 42px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: #c9b5dd;
            font-size: 0.9rem;
        }

        @media (max-width: 980px) {
            .nav {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px 0;
            }

            .nav-links {
                width: 100%;
                overflow-x: auto;
                gap: 16px;
                padding-bottom: 4px;
            }

            .dropdown {
                left: 0;
                transform: none;
            }

            .nav-links a {
                padding: 8px 0;
            }

            .hero-panel,
            .program-grid,
            .news-grid,
            .footer-grid,
            .split,
            .donate-box,
            .rescue-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: auto;
            }

            .hero-panel {
                margin-top: 48px;
            }

            .metric {
                border-right: 0;
                border-bottom: 1px solid var(--line);
            }

            .metric:last-child {
                border-bottom: 0;
            }

            .section-head {
                display: block;
            }

            .section-head p {
                margin-top: 16px;
            }
        }

        @media (max-width: 640px) {
            .topbar-inner {
                display: none;
            }

            .brand {
                min-width: 0;
            }

           .hero-inner {
    position: relative;
    z-index: 5;
}

.swiper-slide-active h1 {
    animation: slideLeft .9s ease forwards;
}

.swiper-slide-active p {
    animation: slideLeft 1.2s ease forwards;
}

@keyframes slideLeft {

    from {
        opacity: 0;
        transform: translateX(-60px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }

}

            .hero p {
                margin-bottom: 24px;
            }

            section {
                padding: 58px 0;
            }

            .photo-stack {
                grid-template-columns: 1fr;
            }

            .photo-stack img:last-child {
                margin-bottom: 0;
            }

            .donate-box {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <span>KFA HQ Building, First Floor, Room 12, Nakuru, Kenya</span>
            <span>HOCAN USA Office: +1 559 779 0005</span>
        </div>
    </div>

    <header class="site-header">
        <nav class="nav" aria-label="Main navigation">
            <a class="brand" href="/">
                <img class="brand-logo" src="{{ asset('images/hocan-logo.png') }}" alt="HOCAN logo">
                <span>
                    <strong>HOCAN</strong>
                    <span>Hosanna Child Advocacy Network</span>
                </span>
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <div class="nav-group">
                    <a href="{{ url('/about') }}">About ▾</a>
                    <div class="dropdown">
                        <a href="{{ url('/about') }}">About HOCAN</a>
                        <a href="{{ url('/about#ceo') }}">A Word From The CEO</a>
                    </div>
                </div>
                <div class="nav-group">
                    <a href="{{ url('/projects') }}">Projects ▾</a>
                    <div class="dropdown">
                        @foreach (config('hocan.projects', []) as $project)
                            <a href="{{ url('/projects/'.$project['slug']) }}">{{ $project['title'] }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ url('/news') }}">News</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </div>
            <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Donate</a>
        </nav>
    </header>

    <main>
        {{-- <section class="hero">
            <div class="hero-inner">
                <div class="eyebrow">HOCAN Child Protection</div>
                <h1>Protecting girls. Restoring dignity. Rebuilding futures.</h1>
                <p>
                    Hosanna Child Advocacy Network rescues and protects girls and adolescents affected by SGBV,
                    providing safe shelter, survivor care, education support, and a path toward healing and justice.
                </p>
                <div class="hero-actions">
                    <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Support the Mission</a>
                    <a class="button button-outline" href="{{ url('/projects') }}">Explore Programs</a>
                </div>

                <div class="hero-panel" aria-label="HOCAN impact highlights">
                    <div class="metric">
                        <strong>24/7</strong>
                        <span>Protection-first response for girls in urgent rescue situations</span>
                    </div>
                    <div class="metric">
                        <strong>7</strong>
                        <span>Core programs serving girls, women, children, and families</span>
                    </div>
                    <div class="metric">
                        <strong>2</strong>
                        <span>Kenya and USA offices supporting the work</span>
                    </div>
                    <div class="metric">
                        <strong>1</strong>
                        <span>Shared mission: every child safe, heard, and loved</span>
                    </div>
                </div>
            </div>
        </section> --}}
        <section class="hero-slider">

    <div class="swiper heroSwiper">

        <div class="swiper-wrapper">

            <div class="swiper-slide hero-slide slide1">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">HOCAN Child Protection</div>

        <h1>
            Protecting Girls and Young Women.<br>
            Restoring dignity.<br>
            Rebuilding Hope & Future.
        </h1>

        <p>
            HOCAN rescues and protects girls affected by Sexual and Gender-Based Violence,
            providing safe shelter, survivor care, education support, and a path toward healing and justice.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/donations/donation-form">
                Support the Mission
            </a>

            <a class="button button-outline" href="/projects">
                Explore Programs
            </a>
        </div>
    </div>
</div>

            <div class="swiper-slide hero-slide slide2">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">Education Support</div>

        <h1>
            Every child deserves<br>
            safety, learning,<br>
            and hope.
        </h1>

        <p>
            We help Survivors of SGBV remain in school, access educational opportunities,
            and regain confidence to pursue their dreams.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/projects">
                Learn More
            </a>
        </div>
    </div>
</div>

            <div class="swiper-slide hero-slide slide3">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">Positive Parenting & Community Outreach</div>

        <h1>
            Communities united<br>
            to protect children<br>
            from abuse.
        </h1>

        <p>
            Through awareness campaigns, positive parenting programs, and school engagement,
            we empower communities to safeguard children.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/contact">
                Join Us
            </a>
        </div>
    </div>
</div>
<div class="swiper-slide hero-slide slide4">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">HOCAN Safe Shelter</div>

        <h1>
            A safe place today.<br>
            A brighter tomorrow. <br>
            Protect Her Today, Empower Her Tomorrow.
        </h1>

        <p>
            Our rescue centre provides protection, care, counseling, legal support and a secure
            environment for survivors escaping violence and abuse.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/projects/sgbv-vac-awareness-prevention">
                View Rescue Centre
            </a>
        </div>
    </div>
</div>
<div class="swiper-slide hero-slide slide5">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">Women Empowerment</div>

        <h1>
            Empowering women.<br>
            Strengthening families.
        </h1>

        <p>
            Empowering Women and Caregivers with practical skills and economic opportunities to achieve se;f-resilience and lasting impact.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/projects/women-empowerment-program">
                Discover More
            </a>
        </div>
    </div>
</div>
<div class="swiper-slide hero-slide slide6">
    <div class="slide-bg"></div>

    <div class="hero-inner">
        <div class="eyebrow">Hope In Action</div>

        <h1>
            Together we can<br>
            change lives and<br>
            restore hope.
        </h1>

        <p>
            Every donation, partnership, and act of support helps create safer futures
            for girls, children, and vulnerable families across Kenya.
        </p>

        <div class="hero-actions">
            <a class="button button-primary" href="/donations/donation-form">
                Donate Today
            </a>

            <a class="button button-outline" href="/contact">
                Partner With Us
            </a>
        </div>
    </div>
</div>

        </div>

        <div class="swiper-pagination"></div>

        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

    </div>

</section>

       <section>
    <div class="section-inner split">
        <div class="photo-stack-wrap">
            <div class="photo-stack">
                <img src="{{ asset('images/smiles.jpg') }}" alt="HOCAN children">
                <img src="{{ asset('images/beautifulgirl.jpg') }}" alt="HOCAN community">
            </div>
            <div class="stat-badge">
                <strong>500+</strong>
                <span>Girls supported since founding</span>
            </div>
        </div>

        <div>
            <div class="section-kicker">About HOCAN</div>
            <h2 class="section-title">A girl-centered organization built around protection, healing, and dignity.</h2>

            <p class="section-copy">
                Hosanna Child Advocacy Network (HOCAN) is a registered Community-Based
                Organization in Nakuru County, Kenya, committed to safeguarding children
                and adolescents affected by Sexual and Gender-Based Violence (SGBV).
            </p>
            <p class="section-copy">
                We rescue and protect survivors, offer safe shelter, and walk with them
                through healing and justice — while educating families and communities
                on prevention and children's rights.
            </p>

            <ul class="pill-list">
                <li><span class="check">✓</span><span>Safe and supportive shelter for girls and survivors of SGBV.</span></li>
                <li><span class="check">✓</span><span>Education support that helps young survivors continue learning and rebuild confidence.</span></li>
                <li><span class="check">✓</span><span>Community outreach that teaches child rights, prevention, parenting, and shared responsibility.</span></li>
            </ul>
        </div>
    </div>
</section>

        <section class="programs">
            <div class="section-inner">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">What we do</div>
                        <h2 class="section-title">Programs designed around rescue, recovery, and empowerment.</h2>
                    </div>
                    <p class="section-copy">
                        The future Laravel CMS will let HOCAN manage these programs from the admin dashboard.
                    </p>
                </div>

                <div class="program-grid">
                    <article class="program-card">
                        <div class="program-icon">01</div>
                        <h3>Child Protection Program</h3>
                        <p>Safeguarding girls and children, responding to abuse, and strengthening community awareness.</p>
                        <a href="{{ url('/projects/child-protection-program') }}">Read more</a>
                    </article>
                    <article class="program-card">
                        <div class="program-icon">02</div>
                        <h3>HOCAN SGBV Rescue Centre</h3>
                        <p>Temporary shelter, survivor care, and coordinated support through healing and justice.</p>
                        <a href="{{ url('/projects/sgbv-vac-awareness-prevention') }}">Read more</a>
                    </article>
                    <article class="program-card">
                        <div class="program-icon">03</div>
                        <h3>Education Support</h3>
                        <p>Helping survivors and vulnerable girls stay in school and regain their dreams.</p>
                        <a href="{{ url('/projects/education-support-for-sgbv-vac-victims') }}">Read more</a>
                    </article>
                    <article class="program-card">
                        <div class="program-icon">04</div>
                        <h3>Women Empowerment</h3>
                        <p>Supporting women and caregivers with skills, dignity, resilience, and opportunity.</p>
                        <a href="{{ url('/projects/women-empowerment-program') }}">Read more</a>
                    </article>
                    <article class="program-card">
                        <div class="program-icon">05</div>
                        <h3>Parenting & Outreach</h3>
                        <p>Equipping families, schools, and communities to create safer spaces for girls and children.</p>
                        <a href="{{ url('/projects/parenting-education-community-outreach') }}">Read more</a>
                    </article>
                    <article class="program-card">
                        <div class="program-icon">06</div>
                        <h3>Refugee & Migrant Support</h3>
                        <p>Care and advocacy for girls, children, and families navigating displacement and vulnerability.</p>
                        <a href="{{ url('/projects/refugee-migrant-support') }}">Read more</a>
                    </article>
                </div>
            </div>
        </section>

        <section class="rescue">
            <div class="section-inner rescue-grid">
                <div>
                    <div class="section-kicker" style="color:#f7eefe">Protection response</div>
                    <h2 class="section-title">A safe pathway for girls who need urgent care.</h2>
                    <p class="section-copy">
                        HOCAN's work should be easy to understand and easy to support. This section will later connect
                        to clear rescue centre details, referral information, and verified contact channels.
                    </p>
                </div>
                <a class="button button-primary" href="{{ url('/contact') }}">Contact HOCAN</a>
            </div>
        </section>

        <section>
            <div class="section-inner">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">What's happening</div>
                        <h2 class="section-title">Recent activities and stories of transformation.</h2>
                    </div>
                    <a class="button button-dark" href="{{ url('/news') }}">View all news</a>
                </div>

                <div class="news-grid">
                    <article class="news-card">
                        <img src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=1100&q=80" alt="Community meeting">
                        <div class="news-body">
                            <span class="date">December 12, 2025</span>
                            <h3>A journey of transformation</h3>
                            <p>Walking alongside lives being transformed through protection, care, and restoration.</p>
                        </div>
                    </article>
                    <article class="news-card">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80" alt="Girls learning in class">
                        <div class="news-body">
                            <span class="date">December 12, 2025</span>
                            <h3>Empowering survivors through education</h3>
                            <p>Reviving dreams through learning support and renewed confidence.</p>
                        </div>
                    </article>
                    <article class="news-card">
                        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80" alt="Community group">
                        <div class="news-body">
                            <span class="date">February 12, 2024</span>
                            <h3>A recent CCI meeting in Nakuru</h3>
                            <p>Strengthening collaboration around temporary shelter, care, and support.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="donate">
            <div class="section-inner donate-box">
                <div>
                    <div class="section-kicker">Give hope</div>
                    <h2 class="section-title">Your support helps protect a girl today and rebuild a future tomorrow.</h2>
                    <p class="section-copy">
                        Donation details will be connected to the admin settings later. For now, this prototype shows
                        how giving can become a clear, confident part of the site.
                    </p>
                    <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Donate Now</a>
                </div>
                <div class="donate-options">
                    <div class="donate-option"><span>Emergency shelter</span><strong>High priority</strong></div>
                    <div class="donate-option"><span>School support</span><strong>Ongoing</strong></div>
                    <div class="donate-option"><span>Community outreach</span><strong>Monthly</strong></div>
                </div>
            </div>
        </section>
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
                    <p>USA Office: 6737 N. Milburn Ave, Ste 160 PMB62, Fresno, CA 93722</p>
                </div>
            </div>
            <div class="copyright">Copyright &copy; {{ date('Y') }} HOCAN. All rights reserved.</div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
var swiper = new Swiper('.heroSwiper', {

    loop: true,

    speed: 1200,

    effect: 'fade',

    fadeEffect: {
        crossFade: true
    },

    autoplay: {
        delay: 7000,
        disableOnInteraction: false,
    },

    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },

    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    }
});
</script>
</body>
</html>
