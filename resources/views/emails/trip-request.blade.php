@php
    $r = $tripRequest;
    $rows = [
        'Tour' => $r->tour_title ?? ($r->interest ?: 'Not sure yet / custom'),
        'Name' => $r->name,
        'Email' => $r->email,
        'Phone / WhatsApp' => $r->phone,
        'Country' => $r->country,
        'Travel date' => $r->travel_date,
        'Trip length' => $r->days ? $r->days.' days' : null,
        'Travellers' => $r->adults.' adult(s)'.($r->children ? ', '.$r->children.' child(ren)' : ''),
        'Accommodation' => $r->accommodation,
        'Budget per person' => $r->budget,
        'Sent from' => $r->source === 'home' ? 'Home page form' : 'Contact page',
        'Received' => $r->created_at?->format('j M Y, H:i'),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f5f0ec;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#06402b;padding:20px 24px;color:#ffffff;">
                <p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#ffa62b;">New trip request</p>
                <h1 style="margin:6px 0 0;font-size:22px;">{{ $r->name }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:20px 24px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                    @foreach (array_filter($rows) as $label => $value)
                        <tr>
                            <td style="padding:8px 0;border-bottom:1px solid #eee;color:#64748b;width:40%;vertical-align:top;">{{ $label }}</td>
                            <td style="padding:8px 0;border-bottom:1px solid #eee;font-weight:bold;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>

                @if ($r->message)
                    <p style="margin:20px 0 6px;color:#64748b;font-size:14px;">Message</p>
                    <p style="margin:0;padding:14px;background:#f5f0ec;border-radius:8px;font-size:14px;line-height:1.6;white-space:pre-line;">{{ $r->message }}</p>
                @endif

                <p style="margin:24px 0 0;font-size:13px;color:#64748b;">Reply to this email to answer {{ $r->name }} directly.</p>
            </td>
        </tr>
    </table>
</body>
</html>
