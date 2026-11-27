@extends('layouts.site')

@section('title', 'Contact | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">Contact</div>
            <h1>{{ content('contact.hero.title', 'Contact us and together let’s make a difference.') }}</h1>
            <p>{{ content('contact.hero.intro', 'Reach HOCAN’s country office for child protection, SGBV rescue, partnerships, donations, and general inquiries.') }}</p>
        </div>
    </section>

    <section>
        <div class="section-inner split">
            <div>
                <div class="section-kicker">HOCAN Country Office</div>
                <h2 class="section-title">{{ content('contact.office.title', 'Nakuru, Kenya') }}</h2>
                <p class="section-copy">
                    Telephone: +254 720 550 035<br>
                    Email: info@hocan.org<br>
                    KFA HQ Building, First Floor Room 12<br>
                    P.O. Box 13200-20100<br>
                    Nakuru, Kenya
                </p>
                <div class="feature-box">
                    <h3>HOCAN USA Office</h3>
                    <p class="section-copy" style="margin-bottom: 0;">
                        6737 N. Milburn Ave<br>
                        Ste 160 PMB62<br>
                        Fresno, CA 93722<br>
                        +1 559 779 0005
                    </p>
                </div>
            </div>
            <div class="card">
                <h2>Send a message</h2>
                @if (session('status'))
                    <p class="section-copy" style="padding: 12px 14px; background: var(--blue-100); border-radius: 6px;">{{ session('status') }}</p>
                @endif
                <form class="contact-form" method="post" action="{{ url('/contact') }}">
    @csrf
    
    <input type="text" name="name" placeholder="Your name" required>
    <input type="email" name="email" placeholder="Email address" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <textarea name="message" placeholder="Type here" required></textarea>
    
    <button class="button button-primary" type="submit">Send Message</button>
</form>
            </div>
        </div>
    </section>
@endsection
