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
@endsection
