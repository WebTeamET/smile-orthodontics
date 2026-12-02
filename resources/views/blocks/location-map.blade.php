{{--
  Location map (radicle/location-map). Figma: Barrington Office "Section 2 (maps section)" (2:22784).
  A live Google map (iframe) fills the band; the office card sits on it. Phones: the map on top,
  the card overlapping its lower edge.
  Editor: resources/js/editor/location-map.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('location-map-title-'))

<section class="location-map {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($mapUrl)
        <div class="location-map__map">
            <iframe class="location-map__iframe" src="{{ $mapUrl }}" title="{{ sprintf(__('Map: %s', 'radicle'), wp_strip_all_tags($title ?: $address)) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            {{-- Figma tints the map with Blue 3 at 20%; it doesn't catch clicks, so the map stays usable. --}}
            <span class="location-map__tint" aria-hidden="true"></span>
        </div>
    @endif

    <div class="site-container location-map__inner">
        <div class="location-map__card" data-fade-up>
            @if ($title)
                <h2 class="section-title location-map__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
            @endif
            <ul class="location-map__info">
                @if ($address)
                    <li class="location-map__item">
                        <span class="location-map__icon" aria-hidden="true"><x-icon-map-pin class="location-map__svg location-map__svg--pin" /></span>
                        <a class="location-map__link" href="{{ $addressUrl }}" target="_blank" rel="noopener">{{ $address }}<span class="sr-only"> {{ __('(opens Google Maps in a new tab)', 'radicle') }}</span></a>
                    </li>
                @endif
                @if ($phone)
                    <li class="location-map__item">
                        <span class="location-map__icon" aria-hidden="true"><x-icon-phone class="location-map__svg location-map__svg--phone" /></span>
                        <a class="location-map__link" href="{{ $phoneUrl }}">{{ $phone }}</a>
                    </li>
                @endif
                @if ($email)
                    <li class="location-map__item">
                        <span class="location-map__icon" aria-hidden="true"><x-icon-email class="location-map__svg location-map__svg--email" /></span>
                        <a class="location-map__link location-map__link--bold" href="mailto:{{ $email }}">{{ $email }}</a>
                    </li>
                @endif
                @if ($profileUrl && $profileText)
                    <li class="location-map__item">
                        <span class="location-map__icon location-map__icon--google" aria-hidden="true"><x-icon-google class="location-map__svg location-map__svg--google" /></span>
                        <a class="location-map__link location-map__link--bold" href="{{ $profileUrl }}" target="_blank" rel="noopener">{{ $profileText }}<span class="sr-only"> {{ __('(opens in a new tab)', 'radicle') }}</span></a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</section>
