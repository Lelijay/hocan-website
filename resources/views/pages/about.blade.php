@extends('layouts.site')

@section('title', 'About HOCAN | Hosanna Child Advocacy Network')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">About HOCAN</div>
            <h1>{{ content('about.hero.title', 'The voice of disadvantaged children, especially young girls and women at risk.') }}</h1>
            <p>{{ content('about.hero.intro', 'HOCAN is a registered Community-Based Organization in Nakuru City working in children’s rights advocacy, SGBV prevention, and outreach to street children and families.') }}</p>
        </div>
    </section>

    <section>
        <div class="section-inner split">
            <div>
                <div class="section-kicker">{{ content('about.who.kicker', 'Who we are') }}</div>
                <h2 class="section-title">{{ content('about.who.title', 'A community organization built for advocacy, protection, and hope.') }}</h2>
            </div>
            <div class="prose">
                {!! rich_content('about.who.body', '<p>We are a registered Community Based Organization based in Nakuru City. HOCAN is involved in advocacy of children’s rights, sensitizing the community on Sexual and Gender Based Violence prevention, and outreach to street children and families.</p><p>Our work centers girls, women, survivors, children, and families who need protection, dignity, and a renewed chance at life.</p>') !!}
            </div>
        </div>
    </section>

    <section class="soft-section">
        <div class="section-inner">
            <div class="section-kicker">{{ content('about.mission.kicker', 'Mission') }}</div>
            <h2 class="section-title">{{ content('about.mission.title', 'To bring hope to the abused, neglected, and abandoned.') }}</h2>
            <div class="prose" style="max-width: 830px;">
                {!! rich_content('about.mission.body', '<p>HOCAN endeavors to be the voice of disadvantaged children, especially young girls and women who are more at risk, while empowering communities. We aspire to bring hope to those that are abused, neglected, and abandoned and to give them a new lease on life.</p>') !!}
            </div>
        </div>
    </section>

    <section>
        <div class="section-inner">
            <div class="section-kicker">{{ content('about.values.kicker', 'Core values') }}</div>
            <h2 class="section-title">{{ content('about.values.title', 'The principles guiding HOCAN’s service.') }}</h2>
            <div class="card-grid" style="margin-top: 30px;">
                <article class="card">
                    <h3>{{ content('about.value1.title', 'Respect for Diversity') }}</h3>
                    <p>{{ content('about.value1.body', 'HOCAN is sensitive to and respects human diversity including culture, politics, sex, religion, class, nationality, gender, race, age, and disability.') }}</p>
                </article>
                <article class="card">
                    <h3>{{ content('about.value2.title', 'Professionalism') }}</h3>
                    <p>{{ content('about.value2.body', 'HOCAN upholds professional ethics, pursues excellent execution of responsibilities, and is results oriented in service delivery to survivors.') }}</p>
                </article>
                <article class="card">
                    <h3>{{ content('about.value3.title', 'Teamwork') }}</h3>
                    <p>{{ content('about.value3.body', 'We encourage a synergistic way of operation, with each person working toward a common goal and bringing out the best in one another.') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section id="ceo" class="soft-section ceo-inspo-section">
    <div class="section-inner">
        <div class="section-kicker">{{ content('about.ceo.kicker', 'Leadership') }}</div>
        <h2 class="section-title">{{ content('about.ceo.title', 'A Word From The CEO') }}</h2>

        <div class="ceo-inspo-container">
            <!-- Left Portrait Container -->
            <div class="ceo-portrait-box">
                <img src="{{ asset('images/ceo.jpg') }}" alt="HOCAN CEO" class="ceo-portrait-img">
            </div>

            <!-- Right Quote Container with Background Watermark -->
            <div class="ceo-quote-wrapper">
                <!-- Watermark Quote Icon in Background -->
                <div class="quote-watermark" aria-hidden="true">“</div>

                <!-- Top Quote Icon -->
                <div class="quote-mark-icon">“</div>

                <!-- Main Bold Quote -->
                <blockquote class="ceo-bold-quote">
                    {{ content('about.ceo.quote', 'Every child deserves a voice, a safe place to grow, and an opportunity to thrive. Protecting their dignity isn’t just our mission—it is how we rebuild the future of our community.') }}
                </blockquote>

                <!-- CEO Name & Action -->
                <div class="ceo-footer">
                    <div>
                        <h4 class="ceo-author-name">{{ content('about.ceo.name', 'Executive Director & CEO') }}</h4>
                        <p class="ceo-author-org">{{ content('about.ceo.org', 'Hosanna Child Advocacy Network') }}</p>
                    </div>
                    <a class="button button-primary" href="{{ url('/contact') }}">Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

    @php
        $boardMembers = \Illuminate\Support\Facades\Schema::hasTable('board_members')
            ? \App\Models\BoardMember::query()->published()->ordered()->get()
            : collect();
        $boardIntro = content('about.board.intro', '');
    @endphp

    @if($boardMembers->isNotEmpty())
    <section id="board" class="board-section">
        <div class="section-inner">
            <div class="section-kicker">{{ content('about.board.kicker', 'Governance') }}</div>
            <h2 class="section-title">{{ content('about.board.title', 'Board of Directors') }}</h2>
            @if($boardIntro !== '')
                <p class="board-intro">{{ $boardIntro }}</p>
            @endif

            <div class="board-grid">
                @foreach($boardMembers as $member)
                    <article class="board-card">
                        <div class="board-photo">
                            @if($member->photoUrl())
                                <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}, {{ $member->role }}" loading="lazy" decoding="async" width="232" height="232">
                            @else
                                <span class="board-initials" aria-hidden="true">{{ $member->initials() }}</span>
                            @endif
                        </div>
                        <h3 class="board-name">{{ $member->name }}</h3>
                        <p class="board-role">{{ $member->role }}</p>
                        @if(filled($member->bio))
                            <p class="board-bio">{{ $member->bio }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .board-section { background: var(--paper); }
        .board-intro { margin: 16px 0 0; max-width: 720px; color: var(--muted); line-height: 1.7; }
        .board-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px; margin-top: 34px; }
        .board-card {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 26px 20px 22px;
            text-align: center;
            transition: transform 0.2s cubic-bezier(.2,.8,.2,1), box-shadow 0.2s ease;
        }
        .board-card:hover { transform: translateY(-3px); box-shadow: 0 14px 26px rgba(36, 16, 68, 0.10); }
        .board-photo {
            width: 116px;
            height: 116px;
            margin: 0 auto 16px;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(135deg, var(--purple-700), var(--purple-950));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(36, 16, 68, 0.18);
        }
        .board-photo img { width: 100%; height: 100%; object-fit: cover; }
        .board-initials { color: #ffffff; font-weight: 800; font-size: 1.7rem; letter-spacing: 0.03em; }
        .board-name { margin: 0 0 4px; font-size: 1.06rem; font-weight: 800; color: var(--purple-950); line-height: 1.25; }
        .board-role { margin: 0; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--red-600); }
        .board-bio { margin: 10px 0 0; font-size: 0.88rem; line-height: 1.55; color: var(--muted); }
        @media (max-width: 1024px) { .board-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 760px) { .board-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 460px) { .board-grid { grid-template-columns: 1fr; } .board-card { padding: 22px 18px; } }
        @media (prefers-reduced-motion: reduce) {
            .board-card { transition: none; }
            .board-card:hover { transform: none; box-shadow: none; }
        }
    </style>
    @endif
@endsection
