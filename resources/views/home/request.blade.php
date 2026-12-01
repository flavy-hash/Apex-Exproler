{{--
    Short trip request form. Posts to the same handler as the contact page (ContactController@store),
    which saves the request and emails it to SITE_EMAIL. The full booking form lives on /contact-us.
--}}
<section id="plan" class="ax-request scroll-mt-20" aria-labelledby="request-heading">
    <div class="ax-container ax-request-grid">
        <div class="ax-request-visual" data-reveal>
            <p class="ax-request-greeting">{{ $section['greeting'] }}</p>
            <img src="{{ $section['image'] }}" alt="" loading="lazy" decoding="async">
        </div>

        <div class="ax-request-card" data-reveal>
            <h2 id="request-heading" class="ax-heading">{{ $section['title'] }}</h2>
            <p class="mt-2 text-slate-600">{{ $section['text'] }}</p>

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

            <form method="POST" action="{{ route('contact.store') }}" class="ax-form" novalidate>
                @csrf
                <input type="hidden" name="source" value="home">
                <div class="ax-hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <label>
                    <span>Your name</span>
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190">
                </label>
                <label>
                    <span>Travel month</span>
                    <input type="month" name="travel_date" value="{{ old('travel_date') }}" min="{{ now()->format('Y-m') }}">
                </label>
                <label>
                    <span>Travellers</span>
                    <input type="number" name="adults" min="1" max="50" value="{{ old('adults', 2) }}">
                </label>

                <fieldset class="sm:col-span-2">
                    <legend>I'm interested in</legend>
                    <div class="ax-chips">
                        @foreach (config('contact.interests') as $interest)
                            <label class="ax-chip">
                                <input type="radio" name="interest" value="{{ $interest }}" @checked(old('interest', config('contact.interests')[0]) === $interest)>
                                <span>{{ $interest }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <label class="sm:col-span-2">
                    <span>Anything else?</span>
                    <textarea name="message" rows="3" maxlength="3000" placeholder="Budget, special occasions, must-see animals…">{{ old('message') }}</textarea>
                </label>

                <button type="submit" class="ax-btn-accent sm:col-span-2">
                    Send my request <x-icon name="arrow-right" class="size-4" />
                </button>
            </form>
        </div>
    </div>
</section>
