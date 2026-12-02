{{--
  Four icon cards per row (radicle/four-icon-card-grid). Figma: Retainer "Congratulations…" (2:14507).
  Cards: partials/icon-card.blade.php. Editor: resources/js/editor/four-icon-card-grid.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('four-icon-card-grid-title-'))

<section class="four-icon-card-grid four-icon-card-grid--{{ $background }} four-icon-card-grid--border-{{ $cardBorder }} section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'four-icon-card-grid__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container four-icon-card-grid__inner">
        @if ($title || $subtitle || $content)
            <div class="four-icon-card-grid__copy" data-fade-up>
                @if ($title || $subtitle)
                    <div class="four-icon-card-grid__heading">
                        @if ($title)
                            <h2 class="section-title four-icon-card-grid__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                        @endif
                        @if ($subtitle)
                            <p class="section-subtitle four-icon-card-grid__subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                        @endif
                    </div>
                @endif
                @if ($content)
                    <p class="four-icon-card-grid__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <ul class="four-icon-card-grid__list" data-fade-up>
                @foreach ($cards as $card)
                    @include('partials.icon-card', ['card' => $card, 'variant' => 'snow'])
                @endforeach
            </ul>
        @endif

        @if ($closing)
            <p class="four-icon-card-grid__text four-icon-card-grid__closing" data-fade-up>{!! wp_kses($closing, $rich) !!}</p>
        @endif
    </div>
</section>
