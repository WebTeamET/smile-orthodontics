{{--
  Site header (Figma: Header / sticky nav bar / Navigation / Mobile Navigation / Search).
  Content: Appearance → Branding (logo, announcements, buttons) and Appearance → Menus (Header Menu).
  Behaviour (resources/js/header.js), same as the evernpi theme:
   - transparent over the hero; the notice bar scrolls away and the nav stays pinned and turns white
   - announcements rotate in a vertical slider (resources/js/slider.js)
--}}
@php($referral = \App\Branding\Branding::href($branding['referral_url']))
@php($cta = \App\Branding\Branding::href($branding['cta_url']))
@php($announcements = $branding['notice_enabled'] ? $branding['announcements'] : [])

<header
    class="site-header {{ $overHero ? 'is-over-hero' : 'is-solid' }}"
    data-header
    @if ($overHero) data-over-hero @endif
>
    @if ($announcements)
        <div class="site-notice" data-header-notice>
            <div class="site-notice__inner container-nav">
                <div class="site-notice__slider swiper" @if (count($announcements) > 1) data-notice-slider @endif aria-live="off">
                    <div class="swiper-wrapper">
                        @foreach ($announcements as $text)
                            <div class="swiper-slide site-notice__slide">
                                <p class="site-notice__text">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($branding['referral_text'] && $referral)
                    <a class="btn site-notice__btn" href="{{ $referral }}">{{ $branding['referral_text'] }}</a>
                @endif
            </div>
        </div>
    @endif

    <div class="site-nav" data-header-nav>
        <div class="site-nav__inner container-nav">
            <button
                type="button"
                class="site-nav__icon-btn site-nav__menu-toggle"
                aria-controls="mobile-menu"
                aria-expanded="false"
                data-menu-toggle
            >
                <x-icon-menu class="h-18 w-20" />
                <span class="sr-only">{{ __('Menu', 'radicle') }}</span>
            </button>

            <a class="site-nav__logo" href="{{ home_url('/') }}" rel="home">
                @if ($branding['logo_id'])
                    {{-- Shown 141px wide (120 at 1200–1440). Branding's logo.png gets a 1x / 2x srcset with its
                         logo@2x.png in app/filters.php (client QA 2026-11-30: pixelated on high-DPI
                         screens); `sizes` only matters for a large logo with WordPress sub-sizes. --}}
                    {!! \App\Branding\Branding::image($branding['logo_id'], 'medium', [
                        'class' => 'site-nav__logo-img',
                        'alt' => get_bloginfo('name'),
                        'loading' => 'eager',
                        'decoding' => 'async',
                        'sizes' => '141px',
                    ]) !!}
                @else
                    <span class="site-nav__logo-text">{{ get_bloginfo('name') }}</span>
                @endif
            </a>

            @if ($menu)
                <nav class="site-nav__menu" aria-label="{{ __('Main', 'radicle') }}">
                    <ul class="site-nav__list">
                        @foreach ($menu as $item)
                            @include('partials.nav-desktop-item', ['item' => $item])
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="site-nav__actions">
                <div class="site-search" data-search>
                    <button
                        type="button"
                        class="site-nav__icon-btn"
                        aria-controls="site-search-panel"
                        aria-expanded="false"
                        data-search-toggle
                    >
                        <x-icon-search class="size-20" />
                        <span class="sr-only">{{ __('Search', 'radicle') }}</span>
                    </button>

                    <div class="site-search__panel" id="site-search-panel" hidden data-search-panel>
                        <x-icon-search-pointer class="site-search__pointer" data-search-pointer />
                        @include('partials.search-form', ['placeholder' => $branding['search_placeholder'], 'id' => 'header-search'])
                    </div>
                </div>

                @if ($branding['cta_text'] && $cta)
                    <a class="btn site-nav__cta" href="{{ $cta }}" data-appointment-open>{{ $branding['cta_text'] }}</a>
                @endif
            </div>
        </div>

        {{-- Mobile menu (below 1200px): drops down under the bar. --}}
        <div class="mobile-menu" id="mobile-menu" hidden data-mobile-menu>
            @if ($menu)
                <nav aria-label="{{ __('Main', 'radicle') }}">
                    <ul class="mobile-menu__list">
                        @foreach ($menu as $item)
                            @include('partials.nav-mobile-item', ['item' => $item])
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="mobile-menu__buttons">
                @if ($branding['referral_text'] && $referral)
                    <a class="btn btn-outline w-full" href="{{ $referral }}">{{ $branding['referral_text'] }}</a>
                @endif
                @if ($branding['cta_text'] && $cta)
                    <a class="btn btn-primary w-full" href="{{ $cta }}" data-appointment-open>{{ $branding['cta_text'] }}</a>
                @endif
            </div>
        </div>
    </div>
</header>

{{-- Pushes content below the fixed header on pages without a hero. --}}
@unless ($overHero)
    <div class="site-header-spacer" aria-hidden="true"></div>
@endunless
