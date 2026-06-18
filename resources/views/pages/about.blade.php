@extends('layouts.site')

@section('title', 'About HOCAN | Hosanna Child Advocacy Network')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">About HOCAN</div>
            <h1>The voice of disadvantaged children, especially young girls and women at risk.</h1>
            <p>HOCAN is a registered Community-Based Organization in Nakuru City working in children’s rights advocacy, SGBV prevention, and outreach to street children and families.</p>
        </div>
    </section>

    <section>
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Who we are</div>
                <h2 class="section-title">A community organization built for advocacy, protection, and hope.</h2>
            </div>
            <div>
                <p class="section-copy">
                    We are a registered Community Based Organization based in Nakuru City. HOCAN is involved in advocacy of children’s rights,
                    sensitizing the community on Sexual and Gender Based Violence prevention, and outreach to street children and families.
                </p>
                <p class="section-copy">
                    Our work centers girls, women, survivors, children, and families who need protection, dignity, and a renewed chance at life.
                </p>
            </div>
        </div>
    </section>

    <section class="soft-section">
        <div class="section-inner">
            <div class="section-kicker">Mission</div>
            <h2 class="section-title">To bring hope to the abused, neglected, and abandoned.</h2>
            <p class="section-copy" style="max-width: 830px;">
                HOCAN endeavors to be the voice of disadvantaged children, especially young girls and women who are more at risk, while empowering communities.
                We aspire to bring hope to those that are abused, neglected, and abandoned and to give them a new lease on life.
            </p>
        </div>
    </section>

    <section>
        <div class="section-inner">
            <div class="section-kicker">Core values</div>
            <h2 class="section-title">The principles guiding HOCAN’s service.</h2>
            <div class="card-grid" style="margin-top: 30px;">
                <article class="card">
                    <h3>Respect for Diversity</h3>
                    <p>HOCAN is sensitive to and respects human diversity including culture, politics, sex, religion, class, nationality, gender, race, age, and disability.</p>
                </article>
                <article class="card">
                    <h3>Professionalism</h3>
                    <p>HOCAN upholds professional ethics, pursues excellent execution of responsibilities, and is results oriented in service delivery to survivors.</p>
                </article>
                <article class="card">
                    <h3>Teamwork</h3>
                    <p>We encourage a synergistic way of operation, with each person working toward a common goal and bringing out the best in one another.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="ceo" class="soft-section">
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Leadership</div>
                <h2 class="section-title">A Word From The CEO</h2>
            </div>
            <div class="feature-box">
                <p class="section-copy">
                    This section is ready for the CEO’s full message. For now, it can hold a short leadership note focused on HOCAN’s commitment
                    to rescue, protection, education, survivor dignity, and community transformation.
                </p>
                <a class="button button-dark" href="{{ url('/contact') }}">Contact HOCAN</a>
            </div>
        </div>
    </section>
@endsection
