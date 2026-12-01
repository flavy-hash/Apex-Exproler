{{-- Two crossing marquee stripes under the hero. Items are repeated so the loop is seamless. --}}
<div class="ax-ticker" aria-hidden="true">
    @foreach (['ax-ticker-band-a', 'ax-ticker-band-b'] as $band)
        <div class="ax-ticker-band {{ $band }}">
            <div class="ax-ticker-track">
                @foreach (range(1, 2) as $copy)
                    <ul>
                        @foreach ($items as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
