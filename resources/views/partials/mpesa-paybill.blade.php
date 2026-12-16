<div class="paybill-card">
    <p class="paybill-kicker">{{ $kicker ?? 'Pay by M-Pesa' }}</p>
    <h3 class="paybill-title">{{ $title ?? "Give straight to HOCAN's Paybill" }}</h3>

    <div class="paybill-row">
        <span class="paybill-label">Paybill number</span>
        <span class="paybill-value" id="paybill-number">{{ $mpesaPaybill }}</span>
        <button type="button" class="paybill-copy" data-copy="paybill-number">Copy</button>
    </div>
    <div class="paybill-row">
        <span class="paybill-label">Account number</span>
        <span class="paybill-value" id="paybill-account">{{ $mpesaAccount }}</span>
        <button type="button" class="paybill-copy" data-copy="paybill-account">Copy</button>
    </div>

    <ol class="paybill-steps">
        <li>Open M-Pesa on your phone, choose <strong>Lipa na M-Pesa</strong>, then <strong>Pay Bill</strong>.</li>
        <li>Business number: <strong>{{ $mpesaPaybill }}</strong></li>
        <li>Account number: <strong>{{ $mpesaAccount }}</strong></li>
        <li>Enter the amount and your M-Pesa PIN, then confirm.</li>
    </ol>

    <p class="give-footnote">For a receipt by email, send the M-Pesa confirmation message to <a href="mailto:{{ config('hocan.contact.email') }}">{{ config('hocan.contact.email') }}</a>.</p>
</div>
