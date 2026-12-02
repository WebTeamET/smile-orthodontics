{{--
  Instruction card groups (radicle/retainer-instruction). Figma: Retainer "Retainer Instructions" (2:14728).
  Cards: partials/icon-card.blade.php (white). Editor: resources/js/editor/retainer-instruction.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('retainer-instruction-title-'))

<section class="retainer-instruction retainer-instruction--cards-{{ $cardLayout }} section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'retainer-instruction__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container retainer-instruction__inner">
        @if ($title || $content)
            <div class="retainer-instruction__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title retainer-instruction__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p>{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @foreach ($groups as $group)
            <div class="retainer-instruction__group">
                @if ($group['title'])
                    <h3 class="retainer-instruction__group-title">{!! wp_kses($group['title'], $inline) !!}</h3>
                @endif
                @if ($group['cards'])
                    <ul class="retainer-instruction__list" data-fade-up>
                        @foreach ($group['cards'] as $card)
                            @include('partials.icon-card', ['card' => $card, 'variant' => 'white'])
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach

        @if ($noteTitle || $noteContent || $footnote)
            <div class="retainer-instruction__note" data-fade-up>
                @if ($noteTitle && ($noteContent || $footnote))
                    <h3 class="retainer-instruction__note-title">{!! wp_kses($noteTitle, $inline) !!}</h3>
                @endif
                @if ($noteContent)
                    <p>{!! wp_kses($noteContent, $rich) !!}</p>
                @endif
                @if ($footnote)
                    <p class="retainer-instruction__footnote">{!! wp_kses($footnote, $rich) !!}</p>
                @endif
            </div>
        @endif
    </div>
</section>
