{{--
  Image + title cards block (radicle/image-title-cards). Figma: homepage "Section 7" (desktop 2:2356, mobile 2:3743).
  Front-end behaviour: resources/js/slider.js (cards turn into a slider at 768px and below).
  Editor: resources/js/editor/image-title-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('image-title-cards-title-'))

<section class="image-title-cards section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container flex flex-col gap-55 max-768:gap-40">
        @if ($title || $subtitle)
            <div class="flex flex-col gap-10" data-fade-up>
                @if ($title)
                    <h2 class="section-title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($subtitle)
                    <p class="section-subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <div class="image-title-cards__slider swiper" data-cards-slider data-breakpoint="768" data-gap="28">
                <ul class="swiper-wrapper image-title-cards__list" data-fade-up>
                    @foreach ($cards as $card)
                        <li class="swiper-slide image-title-cards__item">
                            {{-- Whole card is the link; its text is the card title. --}}
                            @php($tag = $card['url'] ? 'a' : 'div')
                            <{{ $tag }} class="image-title-cards__card" @if ($card['url']) href="{{ $card['url'] }}" @endif>
                                @if ($card['imageId'])
                                    {!! wp_get_attachment_image((int) $card['imageId'], 'large', false, [
                                        'class' => 'image-title-cards__img',
                                        'alt' => '',
                                        'loading' => 'lazy',
                                        'decoding' => 'async',
                                        // Landscape photos are cropped into tall cards, so they render
                                        // wider than the card: size for a 3:2 image filling 460px / 360px height.
                                        'sizes' => '(min-width: 769px) 690px, 540px',
                                    ]) !!}
                                @endif
                                @if ($card['title'])
                                    <span class="image-title-cards__bar">
                                        <span class="image-title-cards__title">{!! wp_kses($card['title'], $inline) !!}</span>
                                    </span>
                                @endif
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ul>

                @if (count($cards) > 1)
                    @include('partials.slider-arrows', ['class' => 'image-title-cards__nav'])
                @endif
            </div>
        @endif
    </div>
</section>
