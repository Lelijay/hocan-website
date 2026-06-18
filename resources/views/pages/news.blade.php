@extends('layouts.site')

@section('title', 'News | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">News</div>
            <h1>Recent activities and stories of transformation.</h1>
            <p>Follow HOCAN’s work in protection, education, outreach, rescue, and community empowerment.</p>
        </div>
    </section>

    <section>
        <div class="section-inner">
            <div class="news-list">
                @foreach ([
                    ['date' => 'December 12, 2025', 'title' => 'A Journey of Transformation', 'text' => 'At HOCAN, we count it a great privilege to walk alongside lives being transformed. Touching lives and witnessing restoration is our greatest joy.'],
                    ['date' => 'December 12, 2025', 'title' => 'Empowering Survivors Through Education', 'text' => 'We revive dreams through education and empower their future.'],
                    ['date' => 'February 12, 2024', 'title' => 'A Recent CCI Meeting in Nakuru', 'text' => 'Charitable Children’s Institutions came out strongly as places of temporary shelter, care, and support for children who have been harmed or need protection.'],
                    ['date' => 'February 6, 2024', 'title' => 'Safer Internet Day Celebrations', 'text' => 'Safer Internet Day raises awareness of a safer and better internet for all, especially for children and young people.'],
                    ['date' => 'September 29, 2022', 'title' => 'Launch of the SGBV Rescue Center', 'text' => 'The SGBV Rescue Center launch marked a major step in creating a safe space for survivors.'],
                    ['date' => 'December 25, 2017', 'title' => 'Sharing Gifts With Street Children', 'text' => 'Christmas outreach included gifts, prayer, conversation, and counselling sessions with street children.'],
                    ['date' => 'November 15, 2017', 'title' => 'Donating Laptops for Computer Lab', 'text' => 'HOCAN supported a computer lab launch as part of its educational support initiative in Nakuru County.'],
                    ['date' => 'September 30, 2017', 'title' => 'Food Donations in Nakuru Slums', 'text' => 'HOCAN distributed foodstuffs in Bondeni and Ronda slum areas as part of community outreach and awareness efforts.'],
                ] as $post)
                    <article class="news-item">
                        <div class="news-thumb" aria-hidden="true"></div>
                        <div>
                            <span class="date">{{ $post['date'] }}</span>
                            <h2 style="margin: 8px 0 10px; color: var(--purple-950);">{{ $post['title'] }}</h2>
                            <p class="section-copy" style="margin: 0;">{{ $post['text'] }}</p>
                            <a class="button button-soft" style="margin-top: 16px;" href="#">Read More</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
