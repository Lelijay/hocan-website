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
        <div class="section-inner" style="max-width: 640px;">
            <div class="give-card" id="give-card">
                <div id="status-banner" class="give-status" style="display:none;"></div>

                <div class="method-tabs">
                    <button type="button" class="method-tab active" data-method="mpesa">
                        <span class="method-icon">📱</span> M-Pesa
                    </button>
                    <button type="button" class="method-tab" data-method="paystack">
                        <span class="method-icon">💳</span> Card / Bank
                    </button>
                </div>

                <!-- M-Pesa form (unchanged) -->
                <form id="donation-form" class="give-form">
                    @csrf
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

                    <label class="give-label" style="margin-top: 22px;">Fund</label>
                    <select name="purpose" class="give-select">
                        <option value="Where it is needed most" selected>Where it is needed most</option>
                        <option>Emergency shelter</option>
                        <option>Education support</option>
                        <option>SGBV Rescue Centre</option>
                        <option>Community outreach</option>
                    </select>

                    <div class="give-divider"></div>

                    <label class="give-label">Your details</label>
                    <input type="text" name="name" class="give-input" placeholder="Full name">
                    <input type="email" name="email" class="give-input" placeholder="Email address">
                    <input type="tel" name="phone" class="give-input" placeholder="M-Pesa phone, e.g. 07XXXXXXXX" required>
                    <textarea name="note" class="give-input" placeholder="Optional note" rows="2"></textarea>

                    <button class="button button-primary give-submit" type="submit" id="donate-btn">Donate via M-Pesa</button>
                    <p class="give-footnote">You'll receive an M-Pesa prompt on your phone to complete this gift.</p>
                </form>

                <!-- Paystack wizard (new) -->
                <div id="paystack-wizard" style="display:none;">

                    <div class="wizard-step" id="step-amount">
                        <h3 class="wizard-title">Choose Amount</h3>
                        <p class="wizard-copy">How much would you like to donate? Your gift goes directly to supporting HOCAN's mission.</p>

                        <div class="give-amount-row">
                            <span class="give-currency">KES</span>
                            <input type="number" id="ps-amount-input" class="give-amount-input" placeholder="0" min="10">
                        </div>

                        <div class="give-amount-quick">
                            <button type="button" class="amount-chip ps-chip" data-amount="1000">1,000</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="2500">2,500</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="5000">5,000</button>
                            <button type="button" class="amount-chip ps-chip" data-amount="10000">10,000</button>
                        </div>

                        <button type="button" class="button button-primary give-submit" id="to-step-info">Continue →</button>
                    </div>

                    <div class="wizard-step" id="step-info" style="display:none;">
                        <button type="button" class="wizard-back" id="back-to-amount">← Back</button>
                        <h3 class="wizard-title">Add Your Information</h3>
                        <p class="wizard-copy">We'll never share this information with anyone.</p>

                        <input type="text" id="ps-name-input" class="give-input" placeholder="Full name">
                        <input type="email" id="ps-email-input" class="give-input" placeholder="Email address *" required>
                        <select id="ps-purpose-input" class="give-select">
                            <option value="Where it is needed most" selected>Where it is needed most</option>
                            <option>Emergency shelter</option>
                            <option>Education support</option>
                            <option>SGBV Rescue Centre</option>
                            <option>Community outreach</option>
                        </select>
                        <textarea id="ps-note-input" class="give-input" placeholder="Optional note" rows="2"></textarea>

                        <div class="wizard-summary">
                            <div class="wizard-summary-row">
                                <span>Payment Amount</span>
                                <strong id="summary-amount">KES 0</strong>
                            </div>
                        </div>

                        <button type="button" class="button button-primary give-submit" id="ps-donate-btn">Donate Now →</button>
                        <p class="give-footnote">You'll be securely redirected to enter your card details.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .give-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 18px 38px rgba(96, 54, 166, 0.1);
            padding: 32px;
        }

        .give-status {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .method-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 26px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 4px;
            background: var(--soft);
        }

        .method-tab {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 10px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            font-weight: 750;
            font-size: 0.95rem;
            color: var(--muted);
            cursor: pointer;
            transition: background 150ms ease, color 150ms ease, box-shadow 150ms ease;
        }

        .method-tab.active {
            background: white;
            color: var(--purple-950);
            box-shadow: 0 6px 14px rgba(96, 54, 166, 0.14);
        }

        .method-icon {
            font-size: 1.05rem;
        }

        .give-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 750;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .give-amount-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px 16px;
            background: var(--soft);
        }

        .give-currency {
            font-weight: 700;
            color: var(--muted);
        }

        .give-amount-input {
            border: 0;
            background: transparent;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--purple-950);
            width: 100%;
            outline: none;
        }

        .give-amount-quick {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .amount-chip {
            border: 1px solid var(--line);
            background: white;
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--purple-700);
            cursor: pointer;
            transition: background 150ms ease, color 150ms ease;
        }

        .amount-chip:hover,
        .amount-chip.active {
            background: var(--purple-700);
            color: white;
            border-color: var(--purple-700);
        }

        .give-select,
        .give-input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 0.98rem;
            font-family: inherit;
            margin-bottom: 12px;
            background: white;
            color: var(--ink);
        }

        .give-divider {
            border-top: 1px solid var(--line);
            margin: 22px 0 18px;
        }

        .give-submit {
            width: 100%;
            margin-top: 8px;
            min-height: 52px;
            font-size: 1.02rem;
        }

        .give-footnote {
            text-align: center;
            color: var(--muted);
            font-size: 0.85rem;
            margin: 14px 0 0;
        }

        .wizard-title {
            color: var(--purple-950);
            font-size: 1.3rem;
            margin: 0 0 8px;
            text-align: center;
        }

        .wizard-copy {
            color: var(--muted);
            text-align: center;
            font-size: 0.9rem;
            margin: 0 0 22px;
        }

        .wizard-back {
            background: none;
            border: 0;
            color: var(--purple-700);
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 14px;
            padding: 0;
        }

        .wizard-summary {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px 16px;
            margin: 18px 0;
        }

        .wizard-summary-row {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            color: var(--purple-950);
        }

        .success-state {
            text-align: center;
            padding: 20px 10px;
        }

        .success-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 999px;
            background: #e6f9ec;
            color: #1a9d54;
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .success-title {
            color: var(--purple-950);
            font-size: 1.7rem;
            margin: 0 0 12px;
        }

        .success-copy {
            color: var(--muted);
            line-height: 1.7;
            max-width: 420px;
            margin: 0 auto 24px;
        }

        .success-receipt {
            display: inline-flex;
            flex-direction: column;
            gap: 4px;
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px 24px;
            margin-bottom: 28px;
        }

        .success-receipt span {
            font-size: 0.78rem;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 700;
        }

        .success-receipt strong {
            color: var(--purple-700);
            font-size: 1.1rem;
            letter-spacing: 0.02em;
        }
    </style>

    <script>
        // ===== Tab switching =====
        document.querySelectorAll('.method-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.method-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                const method = this.dataset.method;

                document.getElementById('donation-form').style.display = method === 'mpesa' ? 'block' : 'none';
                document.getElementById('paystack-wizard').style.display = method === 'paystack' ? 'block' : 'none';

                // Reset wizard back to step 1 whenever switching to it fresh
                if (method === 'paystack') {
                    document.getElementById('step-amount').style.display = 'block';
                    document.getElementById('step-info').style.display = 'none';
                }
            });
        });

        // ===== M-Pesa amount chips =====
        document.querySelectorAll('#donation-form .amount-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.getElementById('amount-input').value = this.dataset.amount;
                document.querySelectorAll('#donation-form .amount-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // ===== M-Pesa submit flow (unchanged) =====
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

        // ===== Paystack wizard =====
        document.querySelectorAll('.ps-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.getElementById('ps-amount-input').value = this.dataset.amount;
                document.querySelectorAll('.ps-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
            });
        });

        document.getElementById('to-step-info').addEventListener('click', function () {
            const amount = document.getElementById('ps-amount-input').value;
            if (!amount || amount < 10) {
                alert('Please enter an amount of at least KES 10.');
                return;
            }
            document.getElementById('summary-amount').textContent = `KES ${Number(amount).toLocaleString()}`;
            document.getElementById('step-amount').style.display = 'none';
            document.getElementById('step-info').style.display = 'block';
        });

        document.getElementById('back-to-amount').addEventListener('click', function () {
            document.getElementById('step-info').style.display = 'none';
            document.getElementById('step-amount').style.display = 'block';
        });

        document.getElementById('ps-donate-btn').addEventListener('click', async function () {
            const amount = document.getElementById('ps-amount-input').value;
            const email = document.getElementById('ps-email-input').value;
            const name = document.getElementById('ps-name-input').value;
            const purpose = document.getElementById('ps-purpose-input').value;
            const note = document.getElementById('ps-note-input').value;

            if (!email) {
                alert('Please enter your email address.');
                return;
            }

            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Preparing secure checkout...';

            try {
                const formData = new FormData();
                formData.append('name', name);
                formData.append('email', email);
                formData.append('amount', amount);
                formData.append('purpose', purpose);
                formData.append('note', note);

                const res = await fetch("{{ route('paystack.initialize') }}", {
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
                    alert(data.message || 'Something went wrong.');
                    btn.disabled = false;
                    btn.textContent = 'Donate Now →';
                    return;
                }

                // Redirect to Paystack's secure hosted page — card entry happens there, never on our site
                window.location.href = data.authorization_url;

            } catch (err) {
                alert('Network error. Please try again.');
                btn.disabled = false;
                btn.textContent = 'Donate Now →';
            }
        });

        // ===== Shared success state =====
        function showSuccessState(receipt, amount) {
            const card = document.getElementById('give-card');
            card.innerHTML = `
                <div class="success-state">
                    <div class="success-icon">✓</div>
                    <h2 class="success-title">Thank you for your gift.</h2>
                    <p class="success-copy">
                        Your donation of <strong>KES ${amount}</strong> will help HOCAN protect and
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

        // ===== Paystack redirect return handling =====
        @if(session('paystack_donation_id'))
            (async () => {
                const res = await fetch(`/mpesa/status/{{ session('paystack_donation_id') }}`);
                const data = await res.json();
                if (data.status === 'completed') {
                    showSuccessState(data.mpesa_receipt, "{{ request('amount', '') }}");
                } else {
                    document.getElementById('status-banner').style.display = 'block';
                    document.getElementById('status-banner').style.background = '#ffe8ed';
                    document.getElementById('status-banner').textContent = 'Payment was not completed. Please try again.';
                }
            })();
        @endif
    </script>
@endsection