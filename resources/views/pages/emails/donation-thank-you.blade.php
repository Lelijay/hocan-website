<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Thank you for your gift</title>
</head>
<body style="margin:0; padding:0; background:#f4f5f7; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <div style="max-width:600px; margin:0 auto; padding:24px;">
        <div style="background:#ffffff; border-radius:10px; padding:28px; border:1px solid #e5e7eb;">
            <p style="margin:0 0 4px; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#6b7280;">
                Hosanna Child Advocacy Network
            </p>
            <h1 style="margin:0 0 16px; font-size:22px; color:#111827;">Thank you for your gift</h1>

            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                @if ($donation->name)
                    Dear {{ $donation->name }},
                @else
                    Dear friend,
                @endif
            </p>

            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                We have received your donation of
                <strong>{{ $donation->currency }} {{ $amount }}</strong>
                @if ($donation->purpose)
                    towards <strong>{{ $donation->purpose }}</strong>
                @endif
                and we are grateful for your trust.
            </p>

            <table style="width:100%; border-collapse:collapse; margin:0 0 18px; font-size:14px;">
                <tr>
                    <td style="padding:8px 0; color:#6b7280; width:45%;">Reference</td>
                    <td style="padding:8px 0; font-weight:bold;">{{ $donation->gateway_reference }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#6b7280;">Method</td>
                    <td style="padding:8px 0;">{{ strtoupper($donation->payment_method) }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#6b7280;">Date</td>
                    <td style="padding:8px 0;">{{ optional($donation->paid_at)->format('d M Y H:i') ?? now()->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                Your support helps us protect girls and children affected by sexual and gender based
                violence in Nakuru County, through rescue, shelter, education support and community outreach.
            </p>

            <p style="margin:0 0 24px; font-size:15px; line-height:1.6;">
                If you have any question about this gift, reply to this email or write to
                <a href="mailto:{{ $contactEmail }}" style="color:#6036a6;">{{ $contactEmail }}</a>
                and quote the reference above.
            </p>

            <p style="margin:0; font-size:15px; line-height:1.6;">
                With gratitude,<br>
                Hosanna Child Advocacy Network
            </p>

            <p style="margin:24px 0 0; padding-top:16px; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280;">
                This gift was made as a donation and is not payment for goods or services.
                No goods or services were provided in exchange for it.
            </p>
        </div>
    </div>
</body>
</html>
