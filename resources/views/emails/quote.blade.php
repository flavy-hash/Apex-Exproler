@php $company = config('quotes.company'); @endphp
<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f5f0ec;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#06402b;padding:22px 26px;color:#ffffff;">
                <p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#ffa62b;">Your quote {{ $quote->number }}</p>
                <h1 style="margin:6px 0 0;font-size:22px;">{{ $quote->title }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 26px;font-size:15px;line-height:1.6;">
                <p style="margin:0 0 14px;">Jambo {{ \Illuminate\Support\Str::before($quote->guest_name, ' ') }},</p>

                @if ($personalMessage)
                    <p style="margin:0 0 14px;">{!! nl2br(e($personalMessage)) !!}</p>
                @else
                    <p style="margin:0 0 14px;">Thank you for planning your trip with us. Please find your personal quote attached as a PDF.</p>
                @endif

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0;background:#f5f0ec;border-radius:8px;">
                    <tr><td style="padding:14px 16px;font-size:14px;">
                        @if ($quote->start_date)
                            <strong>Dates:</strong> {{ $quote->start_date->format('j M Y') }}@if ($quote->end_date) – {{ $quote->end_date->format('j M Y') }}@endif<br>
                        @endif
                        <strong>Travellers:</strong> {{ $quote->travellers() }}<br>
                        <strong>Total:</strong> {{ $quote->money($quote->total()) }}
                        @if ($quote->deposit_percent > 0)
                            <br><strong>Deposit to confirm:</strong> {{ $quote->money($quote->deposit()) }} ({{ $quote->deposit_percent }}%)
                        @endif
                        @if ($quote->valid_until)
                            <br><strong>Valid until:</strong> {{ $quote->valid_until->format('j M Y') }}
                        @endif
                    </td></tr>
                </table>

                <p style="margin:0 0 14px;">To accept, simply reply to this email. If you would like to change anything, just let us know and we will update the quote.</p>
                <p style="margin:0;">Asante sana,<br><strong>{{ $company['name'] }}</strong>
                    @if ($company['phone'])<br>{{ $company['phone'] }}@endif
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
