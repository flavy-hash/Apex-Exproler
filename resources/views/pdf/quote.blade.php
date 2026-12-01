@php
    /** @var \App\Models\Quote $quote */
    $company = config('quotes.company');
    $logo = public_path('image/apex-logo.png');
    $days = $quote->tour?->itinerary ?? collect();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Quote {{ $quote->number }}</title>
    <style>
        @page { margin: 28px 34px 70px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1e293b; line-height: 1.45; }
        h1, h2, h3 { margin: 0; color: #06402b; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; }
        .muted { color: #64748b; }
        .accent { color: #b45a00; }
        .header td { padding-bottom: 14px; border-bottom: 3px solid #0b4a33; }
        .doc-title { font-size: 26px; font-weight: bold; color: #0b4a33; letter-spacing: 2px; text-align: right; }
        .meta { text-align: right; margin-top: 4px; }
        .meta strong { color: #06402b; }
        .box { background: #f5f0ec; padding: 10px 12px; border-radius: 6px; }
        .label { font-size: 8.5px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #b45a00; margin-bottom: 3px; }
        .section { margin-top: 18px; }
        .section-title { font-size: 13px; font-weight: bold; color: #06402b; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; margin-bottom: 8px; }
        .trip-title { font-size: 16px; font-weight: bold; color: #06402b; margin-bottom: 2px; }
        .lines th { background: #0b4a33; color: #fff; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; padding: 6px 8px; text-align: left; }
        .lines td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; }
        .num { text-align: right; white-space: nowrap; }
        .totals td { padding: 5px 8px; }
        .totals .grand td { font-size: 13px; font-weight: bold; color: #fff; background: #0b4a33; }
        .totals .deposit td { font-weight: bold; color: #b45a00; }
        .itinerary td { padding: 5px 6px; border-bottom: 1px solid #eef2f7; }
        .day { width: 62px; font-weight: bold; color: #0b4a33; white-space: nowrap; }
        ul { margin: 0; padding-left: 14px; }
        li { margin-bottom: 2px; }
        .footer { position: fixed; bottom: -50px; left: 0; right: 0; font-size: 8.5px; color: #64748b; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="footer">
        {{ $company['name'] }}
        @if ($company['address']) · {{ $company['address'] }} @endif
        @if ($company['phone']) · {{ $company['phone'] }} @endif
        @if ($company['email']) · {{ $company['email'] }} @endif
        @if ($company['website']) · {{ preg_replace('#^https?://#', '', $company['website']) }} @endif
        @if ($company['registration'])<br>{{ $company['registration'] }}@endif
    </div>

    {{-- Header --}}
    <table class="header">
        <tr>
            <td style="width: 55%;">
                @if (is_file($logo))
                    <img src="{{ $logo }}" alt="{{ $company['name'] }}" style="height: 42px;">
                @else
                    <h1>{{ $company['name'] }}</h1>
                @endif
            </td>
            <td>
                <div class="doc-title">QUOTE</div>
                <div class="meta">
                    <strong>{{ $quote->number }}</strong><br>
                    Date: {{ ($quote->sent_at ?? $quote->created_at ?? now())->format('j M Y') }}<br>
                    @if ($quote->valid_until)
                        Valid until: <strong>{{ $quote->valid_until->format('j M Y') }}</strong>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    {{-- Guest and trip --}}
    <table class="section">
        <tr>
            <td style="width: 48%;" class="box">
                <div class="label">Prepared for</div>
                <strong style="font-size: 12px;">{{ $quote->guest_name }}</strong><br>
                {{ $quote->guest_email }}
                @if ($quote->guest_phone)<br>{{ $quote->guest_phone }}@endif
                @if ($quote->guest_country)<br>{{ $quote->guest_country }}@endif
            </td>
            <td style="width: 4%;"></td>
            <td style="width: 48%;" class="box">
                <div class="label">Your trip</div>
                <div class="trip-title">{{ $quote->title }}</div>
                @if ($quote->start_date)
                    {{ $quote->start_date->format('j M Y') }}@if ($quote->end_date) – {{ $quote->end_date->format('j M Y') }}@endif
                    @if ($quote->end_date) ({{ $quote->start_date->diffInDays($quote->end_date) + 1 }} days)@endif
                    <br>
                @endif
                {{ $quote->travellers() }}
            </td>
        </tr>
    </table>

    @if ($quote->intro)
        <div class="section">{!! nl2br(e($quote->intro)) !!}</div>
    @endif

    {{-- Itinerary from the linked tour --}}
    @if ($days->isNotEmpty())
        <div class="section">
            <div class="section-title">Itinerary</div>
            <table class="itinerary">
                @foreach ($days as $day)
                    <tr>
                        <td class="day">{{ $day->day_label }}</td>
                        <td><strong>{{ $day->title }}</strong></td>
                        <td class="muted" style="width: 34%;">
                            @if ($day->accommodation || $day->stay_text)
                                Overnight: {{ $day->accommodation?->name ?? $day->stay_text }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    {{-- Prices --}}
    <div class="section">
        <div class="section-title">Price</div>
        <table class="lines">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="num" style="width: 50px;">Qty</th>
                    <th class="num" style="width: 90px;">Unit price</th>
                    <th class="num" style="width: 95px;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quote->items ?? [] as $item)
                    @php $qty = (float) ($item['quantity'] ?? 0); $price = (float) ($item['unit_price'] ?? 0); @endphp
                    <tr>
                        <td>{{ $item['description'] ?? '' }}</td>
                        <td class="num">{{ rtrim(rtrim(number_format($qty, 2), '0'), '.') }}</td>
                        <td class="num">{{ $quote->money($price) }}</td>
                        <td class="num">{{ $quote->money($qty * $price) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals" style="width: 52%; margin-left: 48%; margin-top: 6px;">
            <tr><td>Subtotal</td><td class="num">{{ $quote->money($quote->subtotal()) }}</td></tr>
            @if ($quote->discount > 0)
                <tr><td>Discount</td><td class="num">− {{ $quote->money($quote->discount) }}</td></tr>
            @endif
            <tr class="grand"><td>Total ({{ $quote->currency }})</td><td class="num">{{ $quote->money($quote->total()) }}</td></tr>
            @if ($quote->deposit_percent > 0)
                <tr class="deposit"><td>Deposit to confirm ({{ $quote->deposit_percent }}%)</td><td class="num">{{ $quote->money($quote->deposit()) }}</td></tr>
            @endif
        </table>
    </div>

    {{-- Included / not included --}}
    @if ($quote->included || $quote->excluded)
        <table class="section">
            <tr>
                <td style="width: 48%;">
                    @if ($quote->included)
                        <div class="section-title">Included</div>
                        <ul>@foreach ($quote->included as $line)<li>{{ $line }}</li>@endforeach</ul>
                    @endif
                </td>
                <td style="width: 4%;"></td>
                <td style="width: 48%;">
                    @if ($quote->excluded)
                        <div class="section-title">Not included</div>
                        <ul>@foreach ($quote->excluded as $line)<li>{{ $line }}</li>@endforeach</ul>
                    @endif
                </td>
            </tr>
        </table>
    @endif

    @if (config('quotes.payment_instructions'))
        <div class="section">
            <div class="section-title">How to book</div>
            {!! nl2br(e(config('quotes.payment_instructions'))) !!}
        </div>
    @endif

    @if ($quote->terms)
        <div class="section">
            <div class="section-title">Terms</div>
            <div class="muted">{!! nl2br(e($quote->terms)) !!}</div>
        </div>
    @endif

    <p class="section">
        To accept this quote, simply reply to this email
        @if ($company['phone']) or call / WhatsApp us on {{ $company['phone'] }}@endif.
        <span class="accent">Asante sana</span>, we look forward to welcoming you to Tanzania.
    </p>
</body>
</html>
