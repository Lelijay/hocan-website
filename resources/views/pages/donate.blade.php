@extends('layouts.site')

@section('title', 'Donation Form | HOCAN')

@section('content')
    <section class="page-hero">
        <div class="section-inner">
            <div class="crumb">Donate</div>
            <h1>Help protect a girl today and rebuild a future tomorrow.</h1>
            <p>Your giving strengthens rescue, shelter, education support, survivor care, and community outreach in Nakuru County.</p>
        </div>
    </section>

    <section>
        <div class="section-inner split">
            <div>
                <div class="section-kicker">Donation form</div>
                <h2 class="section-title">Choose how you would like to support HOCAN.</h2>
                <p class="section-copy">
                    This is the working front-end donation page. In the next phase we can connect it to payment processing, admin settings,
                    or clear instructions for M-Pesa, bank transfer, and international giving.
                </p>
                <div class="card" style="margin-top: 24px;">
                    <h3>Your donation supports</h3>
                    <ul>
                        <li>Emergency shelter and rescue response</li>
                        <li>Education support for survivors</li>
                        <li>Psychosocial and medical support</li>
                        <li>Community sensitization and child protection outreach</li>
                    </ul>
                </div>
            </div>
            <div class="card">
                <h2>Make a donation</h2>
                @if (session('status'))
                    <p class="section-copy" style="padding: 12px 14px; background: var(--blue-100); border-radius: 6px;">{{ session('status') }}</p>
                @endif
                <form class="contact-form" method="post" action="{{ url('/donations/donation-form') }}">
                    @csrf
                    <input type="text" name="name" placeholder="Full name">
                    <input type="email" name="email" placeholder="Email address">
                    <select name="amount">
                        <option value="">Select donation amount</option>
                        <option>KES 1,000</option>
                        <option>KES 2,500</option>
                        <option>KES 5,000</option>
                        <option>KES 10,000</option>
                        <option>Custom amount</option>
                    </select>
                    <select name="purpose">
                        <option value="">Donation purpose</option>
                        <option>Emergency shelter</option>
                        <option>Education support</option>
                        <option>SGBV Rescue Centre</option>
                        <option>Community outreach</option>
                        <option>Where it is needed most</option>
                    </select>
                    <textarea name="note" placeholder="Optional note"></textarea>
                    <button class="button button-primary" type="submit">Continue Donation</button>
                </form>
            </div>
        </div>
    </section>
@endsection
