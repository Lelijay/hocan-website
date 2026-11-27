@extends('layouts.site')

@section('title', 'Projects | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">Projects</div>
            <h1>Programs designed around rescue, recovery, education, and empowerment.</h1>
            <p>HOCAN endeavors to be the voice of disadvantaged children, especially young girls, and women who are more at risk as well as to empower communities.</p>
        </div>
    </section>

    <section>
        <div class="section-inner">
            <div class="section-kicker">Project areas</div>
            <h2 class="section-title">Explore HOCAN’s core programs.</h2>
            <div class="card-grid" style="margin-top: 30px;">
                @forelse ($projects as $project)
                    <article class="card">
                        @if ($project->heroUrl())
                            <img class="card-media"
                                 src="{{ $project->heroUrl() }}"
                                 alt="{{ $project->title }}"
                                 loading="lazy">
                        @endif

                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->summary }}</p>
                        <a class="button button-soft" style="margin-top: 18px;" href="{{ $project->url() }}">Read More</a>
                    </article>
                @empty
                    <p class="section-copy">Programme pages are being prepared. Please check back shortly.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="soft-section">
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Education support</div>
                <h2 class="section-title">Donate and make a child smile again.</h2>
            </div>
            <div>
                <p class="section-copy">
                    HOCAN offers education support for children of school-going age who are unable to pursue education because of disadvantaged backgrounds.
                    The goal is to give a second chance to those compelled by circumstances to drop out of school.
                </p>
                <a class="button button-primary" href="{{ url('/donations/donation-form') }}">Donate</a>
            </div>
        </div>
    </section>
@endsection
