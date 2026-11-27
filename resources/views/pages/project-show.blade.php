@extends('layouts.site')

@section('title', $project->title.' | HOCAN')
@section('description', $project->summary ?? 'HOCAN programme')

@section('content')
    <section class="page-hero"
        @if ($project->heroUrl())
            style="background:
                linear-gradient(90deg, rgba(36, 16, 68, 0.92), rgba(96, 54, 166, 0.72)),
                url('{{ $project->heroUrl() }}') center / cover no-repeat;"
        @endif
    >
        <div class="section-inner">
            <div class="crumb">Projects</div>
            <h1>{{ $project->heading() }}</h1>
            <p>{{ $project->summary }}</p>
        </div>
    </section>

    <section>
        <div class="section-inner">
            @if ($project->bodyHtml() !== '')
                <article class="prose">
                    {!! $project->bodyHtml() !!}
                </article>
            @endif

            @if (! empty($project->items))
                <div class="card" style="margin-top: 34px;">
                    <h3>Key activities</h3>
                    <ul>
                        @foreach ($project->items as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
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
