{{--
  Image + content cards (radicle/image-content-cards). Figma: Inner Page - Treatments "Section 2" (2:6241).
  Below 1200px the cards become the shared card slider (resources/js/slider.js).
  Editor: resources/js/editor/image-content-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('image-content-cards-title-'))

<section class="image-content-cards image-content-cards--{{ $background }} image-content-cards--text-{{ $textAlign }} image-content-cards--texture-{{ $textureBlend }} section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @php([$bgSrc, $bgW, $bgH] = $bgImageId ? (wp_get_attachment_image_src($bgImageId, 'full') ?: ['', 0, 0]) : ['', 0, 0])
    @if ($bgSrc)
        {{-- Always the full file (no srcset), as the FAQ textures: the band is taller than the texture's
             shape, so it's drawn much wider than the screen and a screen-sized copy would blur it. --}}
        <img class="image-content-cards__bg" src="{{ $bgSrc }}" width="{{ $bgW }}" height="{{ $bgH }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
    @endif

    <div class="site-container flex flex-col gap-55">
        @if ($title || $content)
            <div class="image-content-cards__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title image-content-cards__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="image-content-cards__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <div class="image-content-cards__slider swiper" data-cards-slider data-breakpoint="1199" data-gap="20">
                <ul class="swiper-wrapper image-content-cards__list" data-fade-up>
                    @foreach ($cards as $card)
                        <li class="swiper-slide image-content-cards__item">
                            <article class="card image-content-cards__card">
                                @if ($card['imageId'])
                                    {!! wp_get_attachment_image((int) $card['imageId'], 'large', false, [
                                        'class' => 'image-content-cards__img',
                                        // Decorative: the card title right below says what it is.
                                        'alt' => '',
                                        'loading' => 'lazy',
                                        'decoding' => 'async',
                                        'sizes' => '(min-width: 1200px) 400px, 340px',
                                    ]) !!}
                                @endif
                                <div class="image-content-cards__body">
                                    @if ($card['title'])
                                        <h3 class="h4 image-content-cards__card-title">{!! wp_kses($card['title'], $inline) !!}</h3>
                                    @endif
                                    @if ($card['content'])
                                        <p class="image-content-cards__card-text">{!! wp_kses($card['content'], $rich) !!}</p>
                                    @endif
                                </div>
                                @if ($card['buttonText'] && $card['buttonUrl'])
                                    <a class="btn btn-primary" href="{{ $card['buttonUrl'] }}">
                                        {{ wp_strip_all_tags($card['buttonText']) }}
                                        {{-- Identical "Learn More" links: name each one for screen readers. --}}
                                        @if ($card['title'])
                                            <span class="sr-only">{{ sprintf(__('about %s', 'radicle'), wp_strip_all_tags($card['title'])) }}</span>
                                        @endif
                                    </a>
                                @endif
                            </article>
                        </li>
                    @endforeach
                </ul>

                @if (count($cards) > 1)
                    @include('partials.slider-arrows', ['class' => 'image-content-cards__nav'])
                @endif
            </div>
        @endif
    </div>
</section>
