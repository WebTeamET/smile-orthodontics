{{--
  Hero block (radicle/hero). Figma: "Video 1" (default) and "Slider with Custom Graphics".
  Front-end behaviour: resources/js/slider.js (slider) and resources/js/hero-video.js (video). Editor: resources/js/editor/hero.block.jsx.
--}}
@php($titleTags = ['br' => [], 'em' => [], 'strong' => []])

<section class="hero hero--{{ $mode }} {{ $className }}" data-hero style="--hero-overlay: {{ $overlay }}">
    @if ($mode === 'video')
        <div class="hero__media" aria-hidden="true">
            @if ($posterId)
                {{-- Blurred 32px copy (inline, ~1 KB) shown while the poster downloads, instead of grey. --}}
                @if ($placeholder = \App\Support\ImagePlaceholder::uri((int) $posterId))
                    <img class="hero__img media-placeholder" src="{{ $placeholder }}" alt="" aria-hidden="true">
                @endif
                {{-- Poster = first paint (LCP). The video replaces it once loaded. --}}
                {!! wp_get_attachment_image($posterId, 'full', false, [
                    'class' => 'hero__img',
                    'alt' => '',
                    'loading' => 'eager',
                    'fetchpriority' => 'high',
                    'decoding' => 'async',
                    'sizes' => '100vw',
                ]) !!}
            @endif
            @if ($videoSrc)
                <video class="hero__video" muted loop playsinline preload="none" data-hero-video data-src="{{ $videoSrc }}" data-type="{{ $videoType }}"></video>
            @endif
            @if ($posterId || $videoSrc)
                <span class="hero__overlay"></span>
            @endif
        </div>

        <div class="hero__content">
            <div class="hero__copy" data-fade-up>
                <span class="hero__bar"></span>
                <h1 class="hero__title">{!! wp_kses($title, $titleTags) !!}</h1>
                @if ($subtitle)
                    <p class="hero__subtitle">{!! wp_kses($subtitle, $titleTags) !!}</p>
                @endif
                @if ($buttonText && $buttonUrl)
                    <a class="btn btn-light hero__btn" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
                @endif
            </div>
        </div>
    @else
        <div class="swiper hero__slider" data-hero-slider data-autoplay="{{ $autoplayMs }}" aria-roledescription="carousel" aria-label="{{ __('Highlights', 'radicle') }}">
            <div class="swiper-wrapper">
                @foreach ($slides as $i => $slide)
                    @php($url = \App\Branding\Branding::href((string) $slide['buttonUrl']))
                    <div class="swiper-slide hero__slide" role="group" aria-roledescription="slide" aria-label="{{ sprintf(__('%1$d of %2$d', 'radicle'), $i + 1, count($slides)) }}">
                        <div class="hero__media" aria-hidden="true" style="--hero-focus-m: {{ max(0, min(100, (int) $slide['mobileFocus'])) }}%">
                            @if ($slide['imageId'])
                                {{-- Blurred 32px copy while the photo downloads (see the poster above). --}}
                                @if ($placeholder = \App\Support\ImagePlaceholder::uri((int) $slide['imageId']))
                                    <img class="hero__img media-placeholder" src="{{ $placeholder }}" alt="" aria-hidden="true">
                                @endif
                                {!! wp_get_attachment_image((int) $slide['imageId'], 'full', false, [
                                    'class' => 'hero__img',
                                    'alt' => '',
                                    // Only the first slide is above the fold.
                                    'loading' => $i === 0 ? 'eager' : 'lazy',
                                    'fetchpriority' => $i === 0 ? 'high' : 'low',
                                    'decoding' => 'async',
                                    'sizes' => '100vw',
                                ]) !!}
                            @endif
                            <span class="hero__overlay"></span>
                        </div>

                        <div class="hero__content">
                            <div class="hero__copy" data-fade-up>
                                <span class="hero__bar"></span>
                                {{-- One <h1> per page: the first slide. Others look the same. --}}
                                @if ($i === 0)
                                    <h1 class="hero__title">{!! wp_kses($slide['title'], $titleTags) !!}</h1>
                                @else
                                    <h2 class="hero__title h1">{!! wp_kses($slide['title'], $titleTags) !!}</h2>
                                @endif
                                @if ($slide['subtitle'])
                                    <p class="hero__subtitle">{!! wp_kses($slide['subtitle'], $titleTags) !!}</p>
                                @endif
                                @if ($slide['buttonText'] && $url)
                                    <a class="btn btn-light hero__btn" href="{{ $url }}">{{ wp_strip_all_tags($slide['buttonText']) }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (count($slides) > 1)
                <div class="hero__dots-wrap site-container">
                    <div class="slider-dots hero__dots" data-slider-dots></div>
                </div>
            @endif
        </div>
    @endif
</section>
