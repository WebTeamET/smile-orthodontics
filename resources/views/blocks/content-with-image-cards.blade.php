{{--
  Content + image cards block (radicle/content-with-image-cards). Figma: homepage "Section 1" (desktop 2:2307, mobile 2:3682).
  Front-end behaviour: resources/js/slider.js (four cards in a row from 993px; a slider at 992px and below).
  Editor: resources/js/editor/content-with-image-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('content-with-image-cards-title-'))

<section class="content-with-image-cards section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container flex flex-col gap-55">
        <div class="content-with-image-cards__copy" data-fade-up>
            @if ($title || $subtitle)
                <div class="flex flex-col gap-10">
                    @if ($title)
                        <h2 class="section-title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($subtitle)
                        <p class="section-subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                    @endif
                </div>
            @endif
            @if ($content)
                <p class="content-with-image-cards__text">{!! wp_kses($content, $inline) !!}</p>
            @endif
        </div>

        @if ($cards)
            <div class="content-with-image-cards__slider swiper" data-cards-slider data-breakpoint="992" data-gap="20">
                <ul class="swiper-wrapper content-with-image-cards__list" data-fade-up>
                    @foreach ($cards as $card)
                        <li class="swiper-slide content-with-image-cards__item">
                            <article class="card content-with-image-cards__card">
                                @if ($card['imageId'])
                                    {!! wp_get_attachment_image((int) $card['imageId'], 'large', false, [
                                        'class' => 'content-with-image-cards__img',
                                        // No 'alt' key: WordPress prints the image's Media Library alt text
                                        // (empty when none is set). smileorthodontics.com forces alt="" here.
                                        'loading' => 'lazy',
                                        'decoding' => 'async',
                                        'sizes' => '(min-width: 1200px) 300px, 240px',
                                    ]) !!}
                                @endif
                                @if ($card['title'])
                                    <h3 class="h4 content-with-image-cards__title">{!! wp_kses($card['title'], $inline) !!}</h3>
                                @endif
                                @if ($card['buttonText'] && $card['buttonUrl'])
                                    <a class="btn btn-primary" href="{{ $card['buttonUrl'] }}">
                                        {{ wp_strip_all_tags($card['buttonText']) }}
                                        {{-- Four identical "Learn More" links: name each one for screen readers. --}}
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
                    @include('partials.slider-arrows', ['class' => 'content-with-image-cards__nav'])
                @endif
            </div>
        @endif
    </div>
</section>
