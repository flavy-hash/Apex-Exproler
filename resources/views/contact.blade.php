@extends('layouts.app', ['transparentHeader' => true, 'title' => 'Contact Us'])

@section('content')
    @php
        $nav = config('navigation');
        $visit = \App\Models\SitePage::content('home')['visit'];
        $phone = $nav['contact']['phone'];
        $email = $nav['contact']['email'];
        $whatsapp = $nav['contact']['whatsapp'];
        $waText = $selectedTour
            ? "Hi! I'm interested in the {$selectedTour['title']} tour."
            : $nav['contact']['whatsapp_message'];
        $waUrl = $whatsapp ? 'https://wa.me/'.preg_replace('/\D/', '', $whatsapp).'?text='.rawurlencode($waText) : null;

        $cards = array_filter([
            $waUrl ? ['icon' => 'whatsapp', 'title' => 'WhatsApp', 'text' => 'Fastest reply, usually within the hour', 'value' => $whatsapp, 'href' => $waUrl, 'external' => true] : null,
            $phone ? ['icon' => 'phone', 'title' => 'Call us', 'text' => 'Speak to a planner in Arusha', 'value' => $phone, 'href' => 'tel:'.preg_replace('/[^\d+]/', '', $phone)] : null,
            $email ? ['icon' => 'mail', 'title' => 'Email', 'text' => 'We reply within 24 hours', 'value' => $email, 'href' => 'mailto:'.$email] : null,
            ['icon' => 'pin', 'title' => 'Visit our office', 'text' => $visit['hours'][0]['day'].', '.$visit['hours'][0]['time'], 'value' => $visit['address'], 'href' => '#visit'],
            ['icon' => 'calendar', 'title' => 'Send a request', 'text' => 'Tell us your dates and wishlist', 'value' => 'Plan my trip', 'href' => '#request'],
        ]);

        // Tours grouped by their main category for the <select>.
        $tourGroups = $tours->groupBy(fn ($t) => $t['categories'][0]);
        $currentTour = old('tour', $selectedTour['slug'] ?? 'custom');
        $sent = session('request_sent');
    @endphp

    <section class="ax-page-hero">
        <img src="{{ $contact['hero']['image'] }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li aria-current="page">{{ $contact['hero']['title'] }}</li>
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ ($selectedTour || $selectedStay || $selectedActivity) ? 'Book your trip' : $contact['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $contact['hero']['subtitle'] }}</p>
        </div>
    </section>

    {{-- Ways to reach us --}}
    <section class="ax-contact-cards-wrap" aria-label="Ways to contact us">
        <div class="ax-container">
            <ul class="ax-contact-cards">
                @foreach ($cards as $card)
                    <li>
                        <a href="{{ $card['href'] }}" class="ax-contact-card"
                           @if (! empty($card['external'])) target="_blank" rel="noopener" @endif>
                            <span class="ax-contact-card-icon"><x-icon :name="$card['icon']" class="size-6" /></span>
                            <span class="ax-contact-card-title">{{ $card['title'] }}</span>
                            <span class="ax-contact-card-value">{{ $card['value'] }}</span>
                            <span class="ax-contact-card-text">{{ $card['text'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Booking request --}}
    <section id="request" class="ax-section ax-booking scroll-mt-20" aria-labelledby="request-heading">
        <div class="ax-container ax-booking-grid">
            <div class="ax-booking-card">
                @if ($sent)
                    <div class="ax-booking-success" role="status">
                        <span class="ax-booking-success-icon"><x-icon name="check" class="size-8" /></span>
                        <h2 id="request-heading" class="ax-heading">Asante, {{ $sent }}!</h2>
                        <p>Your request has been received. A planner will get back to you by email, usually within 24 hours.</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('tours.index') }}" class="ax-btn-primary">Keep browsing tours</a>
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ax-btn-outline"><x-icon name="whatsapp" class="size-4" /> Chat on WhatsApp</a>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="ax-eyebrow">Booking request</p>
                    <h2 id="request-heading" class="ax-heading">Plan & book your trip</h2>
                    <p class="mt-2 text-slate-600">Fill in what you know. Everything except your name and email is optional.</p>

                    @if ($errors->any())
                        <div class="ax-form-errors" role="alert">
                            <strong>Please check the form:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="ax-form ax-booking-form" novalidate>
                        @csrf
                        <input type="hidden" name="source" value="contact">
                        <div class="ax-hp" aria-hidden="true">
                            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <label class="sm:col-span-2">
                            <span>Tour</span>
                            <select name="tour">
                                <option value="custom" @selected($currentTour === 'custom')>Custom trip / not sure yet</option>
                                @foreach ($tourGroups as $category => $group)
                                    <optgroup label="{{ config('tours.categories')[$category] ?? ucfirst($category) }}">
                                        @foreach ($group as $tour)
                                            <option value="{{ $tour['slug'] }}" @selected($currentTour === $tour['slug'])>
                                                {{ $tour['title'] }} ({{ $tour['days'] }} {{ Str::plural('day', $tour['days']) }}, from ${{ number_format($tour['price']) }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            <span>Full name *</span>
                            <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"
                                   @error('name') aria-invalid="true" @enderror>
                            @error('name') <em class="ax-field-error">{{ $message }}</em> @enderror
                        </label>
                        <label>
                            <span>Email *</span>
                            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190"
                                   @error('email') aria-invalid="true" @enderror>
                            @error('email') <em class="ax-field-error">{{ $message }}</em> @enderror
                        </label>
                        <label>
                            <span>Phone / WhatsApp</span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" placeholder="+44 …">
                        </label>
                        <label>
                            <span>Country</span>
                            <input type="text" name="country" value="{{ old('country') }}" autocomplete="country-name" maxlength="80">
                        </label>
                        <label>
                            <span>Arrival date</span>
                            <input type="date" name="travel_date" value="{{ old('travel_date') }}" min="{{ now()->toDateString() }}"
                                   @error('travel_date') aria-invalid="true" @enderror>
                            @error('travel_date') <em class="ax-field-error">{{ $message }}</em> @enderror
                        </label>
                        <label>
                            <span>Trip length (days)</span>
                            <input type="number" name="days" value="{{ old('days', $selectedTour['days'] ?? '') }}" min="1" max="60">
                        </label>
                        <label>
                            <span>Adults</span>
                            <input type="number" name="adults" value="{{ old('adults', 2) }}" min="1" max="50">
                        </label>
                        <label>
                            <span>Children (under 16)</span>
                            <input type="number" name="children" value="{{ old('children', 0) }}" min="0" max="50">
                        </label>
                        <label>
                            <span>Accommodation</span>
                            <select name="accommodation">
                                <option value="">Choose…</option>
                                @foreach ($contact['accommodation'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('accommodation') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span>Budget per person</span>
                            <select name="budget">
                                <option value="">Choose…</option>
                                @foreach ($contact['budgets'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('budget') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="sm:col-span-2">
                            <span>Tell us more</span>
                            <textarea name="message" rows="4" maxlength="3000"
                                      placeholder="Special occasions, must-see animals, dietary needs, flight times…">{{ old('message', $prefillMessage) }}</textarea>
                        </label>

                        <div class="ax-booking-submit sm:col-span-2">
                            <button type="submit" class="ax-btn-accent">Send booking request <x-icon name="arrow-right" class="size-4" /></button>
                            <p><x-icon name="shield" class="size-4" /> No payment needed. We reply with a proposal first.</p>
                        </div>
                    </form>
                @endif
            </div>

            <aside class="ax-booking-aside" aria-label="About your booking">
                @if ($selectedTour)
                    <div class="ax-booking-tour">
                        <img src="{{ $selectedTour['image'] }}" alt="{{ $selectedTour['title'] }}" loading="lazy" decoding="async">
                        <div>
                            <p class="ax-tcard-location"><x-icon name="pin" class="size-4" /> {{ $selectedTour['location'] }}</p>
                            <h3>{{ $selectedTour['title'] }}</h3>
                            <p class="ax-booking-tour-meta">
                                {{ $selectedTour['days'] }} {{ Str::plural('day', $selectedTour['days']) }}
                                &middot; from <strong>${{ number_format($selectedTour['price']) }}</strong> pp
                            </p>
                            <a href="{{ route('tours.show', $selectedTour['slug']) }}" class="ax-link-arrow">View tour <x-icon name="arrow-right" class="size-4" /></a>
                        </div>
                    </div>
                @endif

                @if ($selectedStay)
                    @php $stayImg = str_starts_with($selectedStay['image'], 'http') ? $selectedStay['image'] : asset(ltrim($selectedStay['image'], '/')); @endphp
                    <div class="ax-booking-tour">
                        <img src="{{ $stayImg }}" alt="{{ $selectedStay['name'] }}" loading="lazy" decoding="async">
                        <div>
                            <p class="ax-tcard-location"><x-icon name="pin" class="size-4" /> {{ config('accommodations.locations')[$selectedStay['location']] }}</p>
                            <h3>{{ $selectedStay['name'] }}</h3>
                            <p class="ax-booking-tour-meta">{{ $selectedStay['type'] }} &middot; {{ config('accommodations.levels')[$selectedStay['level']] }}</p>
                            <a href="{{ route('accommodations.show', $selectedStay['slug']) }}" class="ax-link-arrow">View stay <x-icon name="arrow-right" class="size-4" /></a>
                        </div>
                    </div>
                @endif

                @if ($selectedActivity)
                    @php $actImg = str_starts_with($selectedActivity['image'], 'http') ? $selectedActivity['image'] : asset(ltrim($selectedActivity['image'], '/')); @endphp
                    <div class="ax-booking-tour">
                        <img src="{{ $actImg }}" alt="{{ $selectedActivity['title'] }}" loading="lazy" decoding="async">
                        <div>
                            <p class="ax-tcard-location"><x-icon name="pin" class="size-4" /> {{ config('activities.locations')[$selectedActivity['location']] }}</p>
                            <h3>{{ $selectedActivity['title'] }}</h3>
                            <p class="ax-booking-tour-meta">{{ $selectedActivity['duration'] }} &middot; {{ $selectedActivity['type'] }}</p>
                            <a href="{{ route('activities.index', ['location' => $selectedActivity['location']]) }}" class="ax-link-arrow">More activities <x-icon name="arrow-right" class="size-4" /></a>
                        </div>
                    </div>
                @endif

                <div class="ax-booking-steps">
                    <h3>What happens next</h3>
                    <ol>
                        @foreach ($contact['next_steps'] as $step)
                            <li>
                                <span>{{ $loop->iteration }}</span>
                                <div>
                                    <strong>{{ $step['title'] }}</strong>
                                    <p>{{ $step['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if ($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ax-booking-wa">
                        <x-icon name="whatsapp" class="size-7" />
                        <span><strong>Prefer to chat?</strong> Message us on WhatsApp</span>
                    </a>
                @endif
            </aside>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ax-section ax-faq" aria-labelledby="faq-heading">
        <div class="ax-container ax-faq-grid">
            <div>
                <p class="ax-eyebrow">Good to know</p>
                <h2 id="faq-heading" class="ax-heading">Booking questions</h2>
            </div>
            <div class="ax-faq-list">
                @foreach ($contact['faqs'] as $faq)
                    <details @if ($loop->first) open @endif>
                        <summary>{{ $faq['q'] }}<x-icon name="caret" class="size-5" /></summary>
                        <p>{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    @include('home.visit', ['section' => $visit])
@endsection
