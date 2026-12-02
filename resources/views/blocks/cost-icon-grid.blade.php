{{--
  Cost cards (radicle/cost-icon-grid). Figma: Financial Information "Orthodontic Care Costs" (2:25343).
  Editor: resources/js/editor/cost-icon-grid.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('cost-icon-grid-title-'))

<section class="cost-icon-grid cost-icon-grid--{{ $background }} section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'cost-icon-grid__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container cost-icon-grid__inner">
        @if ($title)
            <h2 class="section-title cost-icon-grid__title" id="{{ $headingId }}" data-fade-up>{!! wp_kses($title, $inline) !!}</h2>
        @endif

        @if ($items)
            <ul class="cost-icon-grid__list" data-fade-up>
                @foreach ($items as $item)
                    <li class="cost-icon-grid__card">
                        @if ($item['iconId'])
                            {{-- Decorative: the amount and label say what it means. --}}
                            <span class="cost-icon-grid__icon">
                                {!! wp_get_attachment_image((int) $item['iconId'], 'full', false, ['alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) !!}
                            </span>
                        @endif
                        <div class="cost-icon-grid__body">
                            @if ($item['title'])
                                <p class="cost-icon-grid__value">{!! wp_kses($item['title'], $inline) !!}</p>
                            @endif
                            @if ($item['content'])
                                <p class="cost-icon-grid__label">{!! wp_kses($item['content'], $inline) !!}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($note || $footnote)
            <div class="cost-icon-grid__note" data-fade-up>
                @if ($note)
                    <p class="cost-icon-grid__note-text">{!! wp_kses($note, $rich) !!}</p>
                @endif
                @if ($footnote)
                    <p class="cost-icon-grid__footnote">{!! wp_kses($footnote, $rich) !!}</p>
                @endif
            </div>
        @endif
    </div>
</section>
