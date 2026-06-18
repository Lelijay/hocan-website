@extends('layouts.site')

@section('title', $project['title'].' | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">Projects</div>
            <h1>{{ $project['title'] }}</h1>
            <p>{{ $project['summary'] }}</p>
        </div>
    </section>

    <section>
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Program overview</div>
                <h2 class="section-title">How this work supports girls, children, families, and survivors.</h2>
            </div>
            <div>
                <p class="section-copy">{{ $project['body'] }}</p>
                <div class="card" style="margin-top: 24px;">
                    <h3>Key activities</h3>
                    <ul>
                        @foreach ($project['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-section">
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Partner with us</div>
                <h2 class="section-title">Your support can help HOCAN expand protection and care.</h2>
            </div>
            <div>
                <p class="section-copy">Every gift strengthens HOCAN’s ability to provide shelter, education support, advocacy, outreach, and survivor-centered care.</p>
                <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Donate Today</a>
            </div>
        </div>
    </section>
@endsection
