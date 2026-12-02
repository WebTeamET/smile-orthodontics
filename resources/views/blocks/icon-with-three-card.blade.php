{{--
  Icon cards, 3 per row (radicle/icon-with-three-card).
  Figma: Phase 1 Space Maintainer "Key Care Instructions" (2:11752).
  Editor: resources/js/editor/icon-with-three-card.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('icon-with-three-card-title-'))

<section class="icon-with-three-card section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'icon-with-three-card__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container icon-with-three-card__inner">
        @if ($title || $content)
            <div class="icon-with-three-card__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title icon-with-three-card__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="icon-with-three-card__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <ul class="icon-with-three-card__list" data-fade-up>
                @foreach ($cards as $card)
                    @include('partials.icon-card', ['card' => $card, 'variant' => 'snow'])
                @endforeach
            </ul>
        @endif
    </div>
</section>
