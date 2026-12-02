{{--
  Site footer (Figma: FOOTER desktop + mobile).
  Content: Appearance → Branding (trust logos, Instagram, offices, social, copyright)
  and Appearance → Menus (Footer Column 1–3, Footer Bottom Links).
  Behaviour: resources/js/footer.js (mobile column accordions, trust-logo slider).
--}}
@php($B = \App\Branding\Branding::class)

<footer class="site-footer">
    {{-- Why Our Patients Love Us --}}
    @if ($branding['trust_logos'])
        <section class="footer-trust" aria-labelledby="footer-trust-title">
          <div class="footer-trust__inner container-footer">
            <h2 class="footer-trust__title" id="footer-trust-title">{!! nl2br(esc_html($branding['trust_title']), false) !!}</h2>
            <div class="footer-trust__logos swiper" data-trust-slider>
                {{-- The logos rise in one after another when the row is scrolled to (client request; the
                     "slides" variant because the slider below 1200px copies them, see animation.js). --}}
                <ul class="swiper-wrapper footer-trust__list" data-fade-up="slides">
                    @foreach ($branding['trust_logos'] as $logo)
                        <li class="swiper-slide footer-trust__logo" @if (! empty($logo['mobile_h'])) style="--logo-h-m: {{ (int) $logo['mobile_h'] }}px" @endif>
                            {{-- Not lazy: lazy logos arrived whenever each download finished, each popping in
                                 and pushing the row along. They're small SVGs, so they load with the page at
                                 low priority and are ready for the fade-in before anyone scrolls down. --}}
                            @php($img = $B::image($logo['id'], 'full', ['loading' => 'eager', 'fetchpriority' => 'low', 'decoding' => 'async']))
                            @if ($logo['url'])
                                <a href="{{ $logo['url'] }}" target="_blank" rel="noopener">{!! $img !!}</a>
                            @else
                                {!! $img !!}
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div class="slider-dots footer-trust__dots" data-slider-dots></div>
            </div>
          </div>
        </section>
    @endif

    {{-- Instagram --}}
    @if ($branding['instagram_shortcode'] || $branding['instagram_images'])
        <section class="footer-instagram" aria-labelledby="footer-instagram-title">
          <div class="footer-instagram__inner container-footer">
            <h2 class="footer-instagram__title" id="footer-instagram-title">
                @if ($branding['instagram_url'])
                    <a href="{{ $branding['instagram_url'] }}" target="_blank" rel="noopener">{{ $branding['instagram_title'] }}</a>
                @else
                    {{ $branding['instagram_title'] }}
                @endif
            </h2>

            @if ($branding['instagram_shortcode'])
                {!! do_shortcode($branding['instagram_shortcode']) !!}
            @else
                <ul class="footer-instagram__grid">
                    @foreach (array_slice($branding['instagram_images'], 0, 5) as $imageId)
                        <li class="footer-instagram__item">
                            <a href="{{ $branding['instagram_url'] }}" target="_blank" rel="noopener" class="footer-instagram__link">
                                {!! $B::image($imageId, 'medium_large', [
                                    'class' => 'footer-instagram__img',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                    'sizes' => '(max-width: 767px) 50vw, 20vw',
                                    'alt' => get_post_meta($imageId, '_wp_attachment_image_alt', true) ?: __('Instagram photo', 'radicle'),
                                ]) !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
          </div>
        </section>
    @endif

    {{-- Offices + menus --}}
    <div class="footer-main">
        <div class="footer-main__inner container-footer">
            <div class="footer-main__brand">
                @if ($branding['offices'])
                    <ul class="footer-offices">
                        @foreach ($branding['offices'] as $office)
                            <li class="footer-office">
                                <x-icon-pin class="footer-office__icon" />
                                <div>
                                    <p class="footer-office__name">
                                        @if ($office['url'])
                                            <a class="footer-link" href="{{ $B::href($office['url']) }}">{{ $office['name'] }}</a>
                                        @else
                                            {{ $office['name'] }}
                                        @endif
                                    </p>
                                    @if ($office['address'])
                                        <p class="footer-office__address">
                                            <a class="footer-link" href="{{ $B::mapHref($office) }}" target="_blank" rel="noopener">{{ $office['address'] }}<span class="sr-only"> {{ __('(opens map in a new tab)', 'sage') }}</span></a>
                                        </p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a class="footer-main__logo" href="{{ home_url('/') }}" rel="home">
                    @if ($branding['logo_id'])
                        {{-- 141px wide at most, as in the header (logo@2x.png for high-DPI screens: app/filters.php). --}}
                        {!! $B::image($branding['logo_id'], 'medium', ['alt' => get_bloginfo('name'), 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '141px']) !!}
                    @else
                        {{ get_bloginfo('name') }}
                    @endif
                </a>
            </div>

            @if ($columns)
                <div class="footer-cols">
                    @foreach ($columns as $column)
                        <nav class="footer-col" aria-label="{{ $column['title'] }}" data-footer-col>
                            <h2 class="footer-col__title footer-col__title--static">{{ $column['title'] }}</h2>
                            <h2 class="footer-col__title footer-col__title--toggle">
                                <button type="button" aria-expanded="false" aria-controls="{{ $column['id'] }}-links" data-footer-col-toggle>
                                    {{ $column['title'] }}
                                    <x-icon-caret class="footer-col__caret size-20" />
                                </button>
                            </h2>
                            <ul class="footer-col__links" id="{{ $column['id'] }}-links">
                                @foreach ($column['items'] as $link)
                                    <li>
                                        <a class="footer-link" href="{{ $link['url'] }}" @if ($link['target']) target="_blank" rel="noopener" @endif @if ($link['current']) aria-current="page" @endif>{{ $link['title'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="footer-bottom">
        <div class="footer-bottom__inner container-footer">
            @if ($legal)
                <nav aria-label="{{ __('Legal', 'radicle') }}">
                    <ul class="footer-bottom__legal">
                        @foreach ($legal as $link)
                            <li><a class="footer-link" href="{{ $link['url'] }}" @if ($link['current']) aria-current="page" @endif>{{ $link['title'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="footer-bottom__meta">
                {{-- © year + site name linking to the home page (as on the evernpi / Pleasanton sites). --}}
                <p class="footer-bottom__meta-item">
                    <x-icon-copyright class="footer-bottom__icon" />
                    <span>{{ date('Y') }}, <a class="footer-link" href="{{ home_url('/') }}" rel="home">{{ $branding['copyright_text'] }}</a></span>
                </p>

                {{-- Agency credit: beating heart + text redraw on hover (same effect as the Pleasanton site). --}}
                @if ($branding['credit_text'])
                    @php($creditTag = $branding['credit_url'] ? 'a' : 'span')
                    <{{ $creditTag }}
                        class="footer-bottom__meta-item encircletechnologies-credit"
                        @if ($branding['credit_url']) href="{{ $branding['credit_url'] }}" target="_blank" rel="noopener" @endif
                    >
                        <x-icon-heart class="footer-bottom__icon encircletechnologies-credit__heart" />
                        <span class="encircletechnologies-credit__text">{{ $branding['credit_text'] }}</span>
                    </{{ $creditTag }}>
                @endif
            </div>

            @php($social = array_filter($branding['social']))
            @if ($social)
                <ul class="footer-social">
                    @foreach ($social as $network => $url)
                        <li>
                            <a class="footer-social__link" href="{{ $url }}" target="_blank" rel="noopener">
                                <x-dynamic-component :component="'icon-' . $network" class="footer-social__icon footer-social__icon--{{ $network }}" />
                                <span class="sr-only">{{ \App\Branding\Branding::SOCIAL_NETWORKS[$network] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
