@extends('layouts.site')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('css/filament/filament/welcome.css') }}">
@endpush

@section('content')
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
                        <a class="button button-primary" href="/donations/donation-form">Support the Mission</a>
                        <a class="button button-outline" href="/projects">Explore Programs</a>
                    </div>
                </div>
            </div>

            <div class="swiper-slide hero-slide slide2">
                <div class="slide-bg"></div>
                <div class="hero-inner">
                    <div class="eyebrow">Education Support</div>
                    <h1>Every child deserves<br>safety, learning,<br>and hope.</h1>
                    <p>
                        We help Survivors of SGBV remain in school, access educational opportunities,
                        and regain confidence to pursue their dreams.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="/projects">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="swiper-slide hero-slide slide3">
                <div class="slide-bg"></div>
                <div class="hero-inner">
                    <div class="eyebrow">Positive Parenting & Community Outreach</div>
                    <h1>Communities united<br>to protect children<br>from abuse.</h1>
                    <p>
                        Through awareness campaigns, positive parenting programs, and school engagement,
                        we empower communities to safeguard children.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="/contact">Join Us</a>
                    </div>
                </div>
            </div>

            <div class="swiper-slide hero-slide slide4">
                <div class="slide-bg"></div>
                <div class="hero-inner">
                    <div class="eyebrow">HOCAN Safe Shelter</div>
                    <h1>
                        A safe place today.<br>
                        A brighter tomorrow.<br>
                        Protect Her Today, Empower Her Tomorrow.
                    </h1>
                    <p>
                        Our rescue centre provides protection, care, counseling, legal support and a secure
                        environment for survivors escaping violence and abuse.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="/projects/sgbv-vac-awareness-prevention">View Rescue Centre</a>
                    </div>
                </div>
            </div>

            <div class="swiper-slide hero-slide slide5">
                <div class="slide-bg"></div>
                <div class="hero-inner">
                    <div class="eyebrow">Women Empowerment</div>
                    <h1>Empowering women.<br>Strengthening families.</h1>
                    <p>
                        Empowering Women and Caregivers with practical skills and economic opportunities to achieve self-resilience and lasting impact.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="/projects/women-empowerment-program">Discover More</a>
                    </div>
                </div>
            </div>

            <div class="swiper-slide hero-slide slide6">
                <div class="slide-bg"></div>
                <div class="hero-inner">
                    <div class="eyebrow">Hope In Action</div>
                    <h1>Together we can<br>change lives and<br>restore hope.</h1>
                    <p>
                        Every donation, partnership, and act of support helps create safer futures
                        for girls, children, and vulnerable families across Kenya.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="/donations/donation-form">Donate Today</a>
                        <a class="button button-outline" href="/contact">Partner With Us</a>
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
                <img src="{{ asset('images/graduation3.png') }}" alt="HOCAN children">
                <img src="{{ asset('images/homeimg.jpg') }}" alt="HOCAN community">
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
            <a class="button button-dark" href="{{ route('news.index') }}">View all news</a>
        </div>

        <div class="news-grid">
            @forelse($latestNews as $item)
                @php
                    $imagePath = $item->image ?? $item->featured_image ?? null;
                    $imageUrl = 'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=1100&q=80';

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
                <article class="news-card">
                    <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $item->title }}" />
                    </a>
                    <div class="news-body">
                        <span class="date">
                            {{ \Carbon\Carbon::parse($item->published_at)->format('F j, Y') }}
                        </span>
                        <h3>
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-blue-600 transition-colors">
                                {{ $item->title }}
                            </a>
                        </h3>
                        <p>
                            {{ Str::limit(strip_tags($item->content), 100) }}
                        </p>
                    </div>
                </article>
            @empty
                <p class="text-gray-500">No recent news available at the moment.</p>
            @endforelse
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
@endsection

@push('scripts')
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
@endpush