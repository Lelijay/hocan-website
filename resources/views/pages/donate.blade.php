@extends('layouts.site')

@section('title', 'Donation Form | HOCAN')

@section('content')
    <!-- Hero Section with Floating Widget Design -->
    <section class="give-hero-section"style="background-image: linear-gradient(135deg, rgba(33, 17, 50, 0.70), rgba(20, 8, 35, 0.85)), url('{{ asset('images/paymentbg1.jpg') }}'); background-size: cover; background-position: center;">
        <div class="give-hero-overlay"></div>
        <div class="section-inner give-hero-container">
            <!-- Left Headline Text -->
            <div class="give-hero-content">
                <div class="crumb-pill">Donate & Support</div>
                <h1 class="give-hero-title">{{ content('donate.hero.title', 'Help protect a girl today and rebuild a future tomorrow.') }}</h1>
                <p class="give-hero-subtitle">
                    Your giving strengthens rescue, shelter, education support, survivor care, and community outreach in Nakuru County.
                </p>
                
                <div class="give-trust-badges">
                    <div class="trust-badge-item">
                        <span class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span> Secure Payment
                    </div>
                    <div class="trust-badge-item">
                        <span class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        </span> Instant M-Pesa &amp; Card
                    </div>
                </div>
            </div>

            <!-- Right Floating Widget Container -->
            <div class="give-widget-wrapper">
                <div class="give-card" id="give-card">
                    <div id="status-banner" class="give-status" style="display:none;"></div>

                    <div class="frequency-row" role="group" aria-label="Giving frequency">
                        <button type="button" class="freq-chip active" data-frequency="one_time">Give once</button>
                        <button type="button" class="freq-chip" data-frequency="monthly">Give monthly</button>
                    </div>
                    <p class="freq-note" id="freq-note">A single gift, processed now.</p>

                    @php
                        $paypalOn = $paypalEnabled ?? false;
                        $cardOn = $paystackEnabled ?? false;
                    @endphp
                    <div class="method-tabs">
                        @if($paypalOn)
                        <button type="button" class="method-tab active" data-method="paypal">
                            <span class="paypal-wordmark">Pay<span>Pal</span></span>
                        </button>
                        @endif
                        @if($cardOn)
                        <button type="button" class="method-tab {{ $paypalOn ? '' : 'active' }}" data-method="card">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                            Card
                        </button>
                        @endif
                        <button type="button" class="method-tab {{ ($paypalOn || $cardOn) ? '' : 'active' }}" data-method="mpesa">
    <img src="{{ asset('images/mpesa.jpg') }}" alt="M-Pesa" class="method-logo">
</button>
                    </div>

                    <!-- M-Pesa panel: STK push once Daraja is live; the Paybill details stay underneath -->
                    <div id="mpesa-panel" style="{{ ($paypalOn || $cardOn) ? 'display:none;' : '' }}">
                    @if($mpesaStkEnabled ?? false)
                    <form id="donation-form" class="give-form">
                        @csrf
                        <input type="hidden" name="frequency" id="frequency-input" value="one_time">
                        <label class="give-label">Amount (KES)</label>
                        <div class="give-amount-row">
                            <span class="give-currency">KES</span>
                            <input type="number" name="amount" id="amount-input" class="give-amount-input" placeholder="0" min="10" required>
                        </div>
                        <div class="give-amount-quick">
                            <button type="button" class="amount-chip" data-amount="1000">1,000</button>
                            <button type="button" class="amount-chip" data-amount="2500">2,500</button>
                            <button type="button" class="amount-chip" data-amount="5000">5,000</button>
                            <button type="button" class="amount-chip" data-amount="10000">10,000</button>
                        </div>

                        <label class="give-label" style="margin-top: 20px;">Fund</label>
                        <select name="purpose" class="give-select">
                            @foreach($funds as $fund)
                                <option value="{{ $fund }}" @selected($loop->first)>{{ $fund }}</option>
                            @endforeach
                        </select>

                        <div class="give-divider"></div>

                        <label class="give-label">Your details</label>
                        <input type="text" name="name" class="give-input" placeholder="Full name">
                        <input type="email" name="email" class="give-input" placeholder="Email address">
                        <input type="tel" name="phone" class="give-input" placeholder="M-Pesa phone, e.g. 07XXXXXXXX" required>
                        <textarea name="note" class="give-input" placeholder="Optional note" rows="2"></textarea>

                        <button class="button button-accent give-submit-btn" type="submit" id="donate-btn">Donate via M-Pesa</button>
                        <p class="give-footnote">You'll receive an M-Pesa prompt on your phone to complete this gift.</p>
                        @if((config('services.mpesa.env') ?? 'sandbox') !== 'production')
                        <p class="give-footnote give-test-note">Testing in progress: prompts currently reach Safaricom test numbers only. If no prompt arrives on your phone, please use the Paybill details below.</p>
                        @endif
                    </form>

                    <div class="give-divider"></div>
                    @include('partials.mpesa-paybill', ['kicker' => 'Or pay directly', 'title' => "Give straight to HOCAN's Paybill"])
                    @else
                    @include('partials.mpesa-paybill')
                    @endif
                    </div>

                    @if($cardOn)
                    <!-- Card panel (Paystack hosted checkout) -->
                    <div id="paystack-panel" style="{{ $paypalOn ? 'display:none;' : 'display:block;' }}">
                        <label class="give-label">Amount (KES)</label>
                        <div class="give-amount-row">
                            <span class="give-currency">KES</span>
                            <input type="number" id="ps-amount-input" class="give-amount-input" placeholder="0" min="10" step="1">
                        </div>
                        <div class="give-amount-quick">
                            <button type="button" class="amount-chip ps-chip" data-amount="1000">1,000</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="2500">2,500</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="5000">5,000</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="10000">10,000</button>
                        </div>

                        <label class="give-label" style="margin-top: 20px;">Fund</label>
                        <select id="ps-purpose-input" class="give-select">
                            @foreach($funds as $fund)
                                <option value="{{ $fund }}" @selected($loop->first)>{{ $fund }}</option>
                            @endforeach
                        </select>

                        <div class="give-divider"></div>

                        <label class="give-label">Your details</label>
                        <input type="email" id="ps-email-input" class="give-input" placeholder="Email address (your receipt goes here)" required>
                        <input type="text" id="ps-name-input" class="give-input" placeholder="Full name">
                        <textarea id="ps-note-input" class="give-input" placeholder="Optional note" rows="2"></textarea>

                        <div id="ps-status" class="give-status" style="display:none;"></div>
                        <button type="button" class="button button-accent give-submit-btn" id="ps-donate-btn">Give by card</button>
                        <p class="give-footnote">You'll be taken to Paystack's secure checkout to pay by card. Gifts are charged in KES.</p>
                    </div>
                    @endif

                                        @if($paypalEnabled ?? false)
                    <!-- PayPal panel -->
                    <div id="paypal-panel" style="{{ ($paypalEnabled ?? false) ? 'display:block;' : 'display:none;' }}">
                        <label class="give-label">Amount</label>
                        <div class="give-amount-row">
                            <span class="give-currency">{{ $paypalSymbol }}</span>
                            <input type="number" id="pp-amount-input" class="give-amount-input" placeholder="0" min="1" step="1">
                        </div>
                        <div class="give-amount-quick">
                            <button type="button" class="amount-chip pp-chip" data-amount="5">5</button>
                            <button type="button" class="amount-chip pp-chip" data-amount="10">10</button>
                            <button type="button" class="amount-chip pp-chip" data-amount="25">25</button>
                            <button type="button" class="amount-chip pp-chip" data-amount="50">50</button>
                            <button type="button" class="amount-chip pp-chip" data-amount="100">100</button>
                        </div>

                        <label class="give-label" style="margin-top: 20px;">Fund</label>
                        <select id="pp-purpose-input" class="give-select">
                            @foreach($funds as $fund)
                                <option value="{{ $fund }}" @selected($loop->first)>{{ $fund }}</option>
                            @endforeach
                        </select>

                        <div id="pp-status" class="give-status" style="display:none;"></div>
                        <button type="button" class="button button-accent give-submit-btn" id="pp-continue">Continue with PayPal</button>
                        <div id="paypal-buttons" style="display:none;"></div>
                        <p class="give-footnote">Gifts made through PayPal are charged in {{ $paypalCurrency }}. You will be asked to sign in to PayPal to approve.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Step Process Bar (Inspiration Section 2) -->
    <section class="process-section">
        <div class="section-inner">
            <h2 class="section-center-heading">How Your Support Works</h2>
            <div class="process-steps-grid">
                <div class="process-step">
                    <div class="step-icon-circle" data-icon="wallet">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                        <span class="step-num">1</span>
                    </div>
                    <h4>Choose Amount</h4>
                    <p>Select your contribution level or custom amount.</p>
                </div>
                <div class="step-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></div>
                <div class="process-step">
                    <div class="step-icon-circle" data-icon="target">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        <span class="step-num">2</span>
                    </div>
                    <h4>Select Fund</h4>
                    <p>Direct your impact to emergency rescue or education.</p>
                </div>
                <div class="step-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></div>
                <div class="process-step">
                    <div class="step-icon-circle" data-icon="zap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span class="step-num">3</span>
                    </div>
                    <h4>Instant Transfer</h4>
                    <p>Complete seamlessly via M-Pesa or Card checkout.</p>
                </div>
                <div class="step-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></div>
                <div class="process-step">
                    <div class="step-icon-circle" data-icon="heart">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        <span class="step-num">4</span>
                    </div>
                    <h4>Direct Impact</h4>
                    <p>Funds immediately support shelter and survivor care.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2x2 Feature Grid (Inspiration Section 3) -->
    <section class="feature-cards-section">
        <div class="section-inner">
            <div class="feature-grid">
                <div class="feature-card card-pastel-purple">
                    <div class="card-icon" data-icon="home"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></div>
                    <div class="card-tag">Emergency Shelter</div>
                    <h3>Safe Refuge & Immediate Care</h3>
                    <p>Provides emergency lodging, healthcare, and psychological support for survivors of SGBV.</p>
                </div>
                <div class="feature-card card-pastel-green">
                    <div class="card-icon" data-icon="graduation-cap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
                    <div class="card-tag">Education Support</div>
                    <h3>Schooling & Skills Development</h3>
                    <p>Ensures vulnerable children remain in school with uniforms, tuition support, and learning material.</p>
                </div>
                <div class="feature-card card-pastel-green">
                    <div class="card-icon" data-icon="heart-pulse"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg></div>
                    <div class="card-tag">Survivor Care</div>
                    <h3>Holistic Rehabilitation</h3>
                    <p>Long-term legal aid, trauma counseling, and reintegration programs for children in need.</p>
                </div>
                <div class="feature-card card-pastel-purple">
                    <div class="card-icon" data-icon="megaphone"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></div>
                    <div class="card-tag">Community Outreach</div>
                    <h3>Advocacy & Prevention</h3>
                    <p>Grassroots sensitization campaigns to eradicate violence and empower families in Nakuru.</p>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Modern Hero Styling with Dark/Image Background */
        .give-hero-section {
            position: relative;
            background: linear-gradient(135deg, #1e1035 0%, #311554 100%), url('/images/hero-bg.jpg') center/cover no-repeat;
            padding: 80px 0;
            color: #ffffff;
            overflow: hidden;
        }

        .give-hero-container {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 50px;
            align-items: center;
        }

        .crumb-pill {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border-radius: 99px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .give-hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .give-hero-subtitle {
            font-size: 1.1rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 30px;
        }

        .give-trust-badges {
            display: flex;
            gap: 20px;
        }

        .trust-badge-item {
            font-size: 0.9rem;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 14px;
            border-radius: 8px;
        }

        /* Floating Widget Card */
        .give-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
            padding: 32px;
            color: #1f2937;
        }

        .give-submit-btn {
            width: 100%;
            margin-top: 12px;
            min-height: 52px;
            font-size: 1.05rem;
            font-weight: 700;
            background: #10b981; /* Vibrant green accent like the reference */
            color: #ffffff;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 150ms ease, background 150ms ease;
        }

        .give-submit-btn:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        /* Process Steps Bar */
        .process-section {
            padding: 70px 0;
            background: #f9fafb;
        }

        .section-center-heading {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 45px;
            color: #111827;
        }

        .process-steps-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .process-step {
            text-align: center;
            flex: 1;
        }

        .step-icon-circle {
            position: relative;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.25);
        }

        .step-icon-circle svg {
            width: 24px;
            height: 24px;
        }

        .step-num {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            color: #047857;
            border: 2px solid #d1fae5;
            font-size: 0.72rem;
            font-weight: 800;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .process-step h4 {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0 0 6px;
            color: #111827;
        }

        .process-step p {
            font-size: 0.88rem;
            color: #6b7280;
            margin: 0;
            line-height: 1.4;
        }

        .step-arrow {
            color: #cbd5e1;
            display: flex;
            align-items: center;
            flex-shrink: 0;
            /* 17px puts a 22px arrow at the 56px circle's centre line */
            align-self: flex-start;
            margin-top: 17px;
        }

        /* Feature Cards 2x2 Grid */
        .feature-cards-section {
            padding: 70px 0;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .feature-card {
            padding: 32px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 30px rgba(17, 24, 39, 0.08);
        }

        .card-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .card-icon svg {
            width: 22px;
            height: 22px;
        }

        .card-pastel-purple .card-icon {
            background: #ede9fe;
            color: #6d28d9;
        }

        .card-pastel-green .card-icon {
            background: #d1fae5;
            color: #047857;
        }

        .card-pastel-purple {
            background: #f5f3ff;
        }

        .card-pastel-green {
            background: #ecfdf5;
        }

        .card-tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #4b5563;
            margin-bottom: 12px;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #111827;
            margin: 0 0 10px;
        }

        .feature-card p {
            font-size: 0.95rem;
            color: #4b5563;
            margin: 0;
            line-height: 1.5;
        }
        .method-logo {
    height: 24px;
    width: auto;
    object-fit: contain;
    display: inline-block;
    vertical-align: middle;
    border-radius: 4px;
}
.hero-section {
    /* Stack a dark purple gradient over the background image */
    background-image: 
        linear-gradient(
            135deg, 
            rgba(33, 17, 50, 0.92), 
            rgba(20, 8, 35, 0.95)
        ), 
        url('/images/paymentbg.jpg');
    
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    
    /* Spacing & layout */
    width: 100%;
    min-height: 80vh;
    display: flex;
    align-items: center;
    position: relative;
}

/* Optional: adjusts active state padding if needed */
.method-tab {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
}
/* Container adjustments for both image tabs */
.method-tab[data-method="mpesa"],
.method-tab[data-method="card"] {
    height: 48px;
}

.method-tab[data-method="mpesa"] {
    padding: 0;
    overflow: hidden; /* Clips the zoomed image within rounded corners */
    height: 48px;
    position: relative;
}

/* Image behavior & smooth transition setup */
.method-tab[data-method="mpesa"] .method-logo {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Fills the tab, as the wider image tabs did before */
    display: block;
    border-radius: 6px;
    transition: transform 300ms cubic-bezier(0.4, 0, 0.2, 1);
}

/* Smooth zoom effect on hover for both */
.method-tab[data-method="mpesa"]:hover .method-logo {
    transform: scale(1.08);
}

/* Slight press response on click */
.method-tab[data-method="mpesa"]:active .method-logo {
    transform: scale(1.02);
}

        /* Standard Form Element Overrides */
        .give-status { padding: 12px 14px; border-radius: 6px; margin-bottom: 20px; font-weight: 600; }
        .method-tabs { display: flex; gap: 8px; margin-bottom: 24px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 4px; background: #f9fafb; }
        .method-tab { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 10px; border: 0; border-radius: 7px; background: transparent; font-weight: 700; font-size: 0.95rem; color: #6b7280; cursor: pointer; }
        .method-tab.active { background: #ffffff; color: #111827; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }

        .frequency-row { display: flex; gap: 8px; margin-bottom: 8px; }
        .freq-chip {
            flex: 1; padding: 10px 12px; border-radius: 8px; border: 1px solid #e5e7eb;
            background: #ffffff; font-weight: 700; font-size: 0.9rem; color: #6b7280; cursor: pointer;
        }
        .freq-chip.active { background: #2f1a4f; border-color: #2f1a4f; color: #ffffff; }
        .freq-note { font-size: 0.8rem; color: #6b7280; margin: 0 0 16px; }
        .give-label { display: block; font-size: 0.8rem; font-weight: 750; text-transform: uppercase; color: #6b7280; margin-bottom: 8px; }
        .give-amount-row { display: flex; align-items: baseline; gap: 8px; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; background: #f9fafb; }
        .give-currency { font-weight: 700; color: #6b7280; }
        .give-amount-input { border: 0; background: transparent; font-size: 2rem; font-weight: 800; color: #111827; width: 100%; outline: none; }
        .give-amount-quick { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
        .amount-chip { border: 1px solid #e5e7eb; background: white; border-radius: 999px; padding: 6px 14px; font-weight: 700; font-size: 0.85rem; color: #374151; cursor: pointer; }
        .amount-chip:hover, .amount-chip.active { background: #111827; color: white; border-color: #111827; }
        .give-select, .give-input { width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px 12px; font-size: 0.95rem; margin-bottom: 10px; background: white; box-sizing: border-box; }
        .give-divider { border-top: 1px solid #e5e7eb; margin: 20px 0 16px; }
        .give-footnote { text-align: center; color: #6b7280; font-size: 0.82rem; margin: 12px 0 0; }
        .wizard-title { font-size: 1.25rem; margin: 0 0 6px; text-align: center; }
        .wizard-copy { color: #6b7280; text-align: center; font-size: 0.88rem; margin: 0 0 18px; }
        .wizard-back { background: none; border: 0; color: #2563eb; font-weight: 700; cursor: pointer; margin-bottom: 12px; }
        .wizard-summary { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 14px; margin: 16px 0; }
        .wizard-summary-row { display: flex; justify-content: space-between; font-weight: 700; }
        .success-state { text-align: center; padding: 20px 10px; }
        .success-icon { display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 999px; background: #e6f9ec; color: #10b981; font-size: 2rem; font-weight: 900; margin-bottom: 16px; }
        .success-title { font-size: 1.6rem; margin: 0 0 10px; }
        .success-copy { color: #6b7280; line-height: 1.6; max-width: 420px; margin: 0 auto 20px; }
        .success-receipt { display: inline-flex; flex-direction: column; gap: 4px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 20px; margin-bottom: 24px; }

        /* PayPal tab label (no logo asset for it yet) */
        .paypal-wordmark { font-weight: 800; font-style: italic; font-size: 1.1rem; letter-spacing: -0.02em; color: #003087; }
        .paypal-wordmark span { color: #009cde; }

        .trust-icon { display: inline-flex; align-items: center; }
        .trust-icon svg { stroke: currentColor; }

        /* Paybill how-to (used while Daraja STK is not configured) */
        .paybill-card { background: #f6fbf7; border: 1px solid #cfe8d5; border-radius: 12px; padding: 20px; }
        .paybill-kicker { margin: 0 0 4px; font-size: 0.75rem; letter-spacing: 0.08em; text-transform: uppercase; color: #2f6b46; font-weight: 700; }
        .paybill-title { margin: 0 0 16px; font-size: 1.2rem; }
        .paybill-row { display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px 12px; margin-bottom: 10px; }
        .paybill-label { font-size: 0.8rem; color: #6b7280; flex: 0 0 42%; }
        .paybill-value { font-size: 1.15rem; font-weight: 800; letter-spacing: 0.04em; flex: 1; }
        .paybill-copy { border: 1px solid #d1d5db; background: #fff; border-radius: 6px; padding: 6px 12px; font-size: 0.82rem; font-weight: 700; cursor: pointer; color: #374151; }
        .paybill-copy:hover { background: #f3f4f6; }
        .paybill-steps { margin: 16px 0 4px; padding-left: 20px; font-size: 0.92rem; line-height: 1.7; color: #374151; }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .give-hero-container { grid-template-columns: 1fr; gap: 35px; }
            .give-hero-title { font-size: 2.2rem; }
            .process-steps-grid { flex-direction: column; gap: 20px; }
            .step-arrow { transform: rotate(90deg); margin: 5px 0; align-self: center; }
            .feature-grid { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        // ===== Frequency chips =====
        let frequency = 'one_time';
        document.querySelectorAll('.freq-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                frequency = this.dataset.frequency;
                document.querySelectorAll('.freq-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('freq-note').textContent = frequency === 'monthly'
                    ? 'A monthly pledge. Our team will contact you to set up the standing order.'
                    : 'A single gift, processed now.';
                document.querySelectorAll('input[name="frequency"]').forEach(input => { input.value = frequency; });
            });
        });

        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        // ===== Tab switching =====
        document.querySelectorAll('.method-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.method-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const panels = {
                    paypal: 'paypal-panel',
                    card: 'paystack-panel',
                    mpesa: 'mpesa-panel',
                };

                Object.values(panels).forEach(id => {
                    const panel = document.getElementById(id);
                    if (panel) panel.style.display = 'none';
                });

                const target = document.getElementById(panels[this.dataset.method]);
                if (target) target.style.display = 'block';
            });
        });

        @if($mpesaStkEnabled ?? false)
        // ===== M-Pesa amount chips =====
        document.querySelectorAll('#donation-form .amount-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.getElementById('amount-input').value = this.dataset.amount;
                document.querySelectorAll('#donation-form .amount-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // ===== M-Pesa submit flow =====
        document.getElementById('donation-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = document.getElementById('donate-btn');
            const statusBox = document.getElementById('status-banner');
            const formData = new FormData(this);

            btn.disabled = true;
            btn.textContent = 'Sending prompt...';
            statusBox.style.display = 'block';
            statusBox.style.background = '#e4f5fb';
            statusBox.textContent = 'Starting your payment...';

            try {
                const res = await fetch("{{ route('mpesa.stkpush') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'ngrok-skip-browser-warning': 'true',
                    },
                    body: formData,
                });

                const data = await res.json();

                if (!res.ok) {
                    statusBox.style.background = '#ffe8ed';
                    statusBox.textContent = data.message || 'Something went wrong.';
                    btn.disabled = false;
                    btn.textContent = 'Donate via M-Pesa';
                    return;
                }

                statusBox.textContent = 'Check your phone and enter your M-Pesa PIN to complete the donation.';
                pollMpesaStatus(data.donation_id, btn, statusBox);

            } catch (err) {
                statusBox.style.background = '#ffe8ed';
                statusBox.textContent = 'Network error. Please try again.';
                btn.disabled = false;
                btn.textContent = 'Donate via M-Pesa';
            }
        });

        function pollMpesaStatus(donationId, btn, statusBox) {
            let attempts = 0;
            const interval = setInterval(async () => {
                attempts++;
                const res = await fetch(`/mpesa/status/${donationId}`);
                const data = await res.json();

                if (data.status === 'completed') {
                    clearInterval(interval);
                    showSuccessState(data.mpesa_receipt, document.getElementById('amount-input').value);
                } else if (data.status === 'failed') {
                    clearInterval(interval);
                    statusBox.style.background = '#ffe8ed';
                    statusBox.textContent = 'Payment was not completed. Please try again.';
                    btn.disabled = false;
                    btn.textContent = 'Donate via M-Pesa';
                } else if (attempts > 20) {
                    clearInterval(interval);
                    statusBox.textContent = "Still waiting for confirmation. You can close this page — we'll record it once completed.";
                    btn.disabled = false;
                    btn.textContent = 'Donate via M-Pesa';
                }
            }, 3000);
        }

        @endif

        // ===== Shared success state =====
        function showSuccessState(receipt, amount, currency = 'KES') {
            const card = document.getElementById('give-card');
            card.innerHTML = `
                <div class="success-state">
                    <div class="success-icon">✓</div>
                    <h2 class="success-title">Thank you for your gift.</h2>
                    <p class="success-copy">
                        Your donation of <strong>${currency} ${amount}</strong> will help HOCAN protect and
                        support girls and children affected by SGBV in Nakuru County.
                    </p>
                    <div class="success-receipt">
                        <span>Reference</span>
                        <strong>${receipt ?? 'Processing'}</strong>
                    </div>
                    <a href="/" class="button button-primary">Back to Home</a>
                </div>
            `;
        }

        // ===== Paybill copy buttons =====
        document.querySelectorAll('.paybill-copy').forEach(btn => {
            btn.addEventListener('click', async function () {
                const source = document.getElementById(this.dataset.copy);
                const text = source ? source.textContent.trim() : '';

                try {
                    await navigator.clipboard.writeText(text);
                    this.textContent = 'Copied';
                } catch (error) {
                    this.textContent = 'Select and copy';
                }

                setTimeout(() => { this.textContent = 'Copy'; }, 1600);
            });
        });

        @if($cardOn)
        // ===== Paystack card checkout =====
        document.querySelectorAll('.ps-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.getElementById('ps-amount-input').value = this.dataset.amount;
                document.querySelectorAll('.ps-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
            });
        });

        function paystackStatus(message, tone) {
            const box = document.getElementById('ps-status');
            box.style.display = 'block';
            box.style.background = tone === 'error' ? '#ffe8ed' : '#e4f5fb';
            box.textContent = message;
        }

        document.getElementById('ps-donate-btn').addEventListener('click', async function () {
            const amount = Number(document.getElementById('ps-amount-input').value || 0);
            const email = document.getElementById('ps-email-input').value.trim();

            if (!amount || amount < 10) {
                paystackStatus('Please enter an amount of at least KES 10.', 'error');
                return;
            }

            if (!email) {
                paystackStatus('Please enter your email address so we can send your receipt.', 'error');
                return;
            }

            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Opening secure checkout...';
            paystackStatus('Opening Paystack checkout...', 'info');

            try {
                const formData = new FormData();
                formData.append('name', document.getElementById('ps-name-input').value);
                formData.append('email', email);
                formData.append('amount', amount);
                formData.append('purpose', document.getElementById('ps-purpose-input').value);
                formData.append('note', document.getElementById('ps-note-input').value);
                formData.append('frequency', frequency);

                const res = await fetch("{{ route('paystack.initialize') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await res.json();

                if (!res.ok || !data.authorization_url) {
                    paystackStatus(data.message || 'We could not start the payment. Please try again.', 'error');
                    btn.disabled = false;
                    btn.textContent = 'Give by card';
                    return;
                }

                // Hosted checkout on Paystack: the donor returns to
                // /paystack/callback, which verifies and then sends them here
                // with the result in session.
                window.location.href = data.authorization_url;
            } catch (err) {
                paystackStatus('Network error. Please try again.', 'error');
                btn.disabled = false;
                btn.textContent = 'Give by card';
            }
        });

        @if(session('paystack_result'))
        (function () {
            const result = @json(session('paystack_result'));

            if (result.status === 'completed') {
                showSuccessState(result.receipt || result.reference, result.amount, result.currency || 'KES');
            } else {
                const box = document.getElementById('status-banner');
                box.style.display = 'block';
                box.style.background = '#ffe8ed';
                box.textContent = 'That card payment was not completed. Please try again or use M-Pesa.';
            }
        })();
        @endif
        @endif

        @if($paypalEnabled ?? false)
        // ===== PayPal =====
        const PAYPAL = {
            clientId: @json($paypalClientId),
            currency: @json($paypalCurrency),
            initializeUrl: "{{ route('paypal.initialize') }}",
            captureUrl: "{{ route('paypal.capture') }}",
            reference: null,
        };

        document.querySelectorAll('.pp-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.getElementById('pp-amount-input').value = this.dataset.amount;
                document.querySelectorAll('.pp-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
            });
        });

        function paypalStatus(message, tone) {
            const box = document.getElementById('pp-status');
            box.style.display = 'block';
            box.style.background = tone === 'error' ? '#ffe8ed' : '#e4f5fb';
            box.textContent = message;
        }

        // Loaded on demand: the SDK is only fetched once a donor reaches the tab.
        function loadPayPalSdk() {
            if (window.paypal) {
                return Promise.resolve(window.paypal);
            }

            if (loadPayPalSdk.promise) {
                return loadPayPalSdk.promise;
            }

            loadPayPalSdk.promise = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://www.paypal.com/sdk/js'
                    + '?client-id=' + encodeURIComponent(PAYPAL.clientId)
                    + '&currency=' + encodeURIComponent(PAYPAL.currency)
                    + '&intent=capture&components=buttons';
                script.onload = () => resolve(window.paypal);
                script.onerror = () => reject(new Error('PayPal SDK failed to load'));
                document.head.appendChild(script);
            });

            return loadPayPalSdk.promise;
        }

        document.getElementById('pp-continue').addEventListener('click', async function () {
            const amount = document.getElementById('pp-amount-input').value;

            if (!amount || Number(amount) < 1) {
                paypalStatus('Please enter an amount of at least 1 ' + PAYPAL.currency + '.', 'error');
                return;
            }

            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Loading PayPal...';

            try {
                const paypal = await loadPayPalSdk();
                const container = document.getElementById('paypal-buttons');
                container.innerHTML = '';
                container.style.display = 'block';

                paypal.Buttons({
                    style: { layout: 'vertical', color: 'gold', shape: 'rect', label: 'donate' },
                    createOrder: async () => {
                        const formData = new FormData();
                        formData.append('amount', document.getElementById('pp-amount-input').value);
                        formData.append('purpose', document.getElementById('pp-purpose-input').value);
                        formData.append('frequency', frequency);

                        const res = await fetch(PAYPAL.initializeUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            paypalStatus(data.message || 'We could not start the PayPal payment.', 'error');
                            throw new Error(data.message || 'PayPal start failed');
                        }

                        PAYPAL.reference = data.reference;

                        return data.id;
                    },
                    onApprove: async (data) => {
                        paypalStatus('Confirming your payment...', 'info');

                        const res = await fetch(PAYPAL.captureUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ order_id: data.orderID, reference: PAYPAL.reference }),
                        });

                        const result = await res.json();

                        if (!res.ok || result.status !== 'completed') {
                            paypalStatus(result.message || 'PayPal did not confirm that payment.', 'error');
                            return;
                        }

                        showSuccessState(
                            result.receipt || result.reference,
                            result.amount,
                            result.currency || PAYPAL.currency
                        );
                    },
                    onCancel: () => paypalStatus('Payment cancelled. You can try again when you are ready.', 'info'),
                    onError: (error) => {
                        console.error('PayPal error', error);
                        paypalStatus('PayPal could not complete that payment. Please try again or use M-Pesa.', 'error');
                    },
                }).render('#paypal-buttons');

                btn.style.display = 'none';
            } catch (error) {
                paypalStatus('PayPal could not be loaded. Please try again or use M-Pesa.', 'error');
                btn.disabled = false;
                btn.textContent = 'Continue with PayPal';
            }
        });
        @endif
    </script>
@endsection