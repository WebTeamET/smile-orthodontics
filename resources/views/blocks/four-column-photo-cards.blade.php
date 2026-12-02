{{--
  Image card grid (radicle/four-column-photo-cards). Figma: Common Orthodontic Problems "Section 10" (2:27660).
  Editor: resources/js/editor/four-column-photo-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('four-column-photo-cards-title-'))

<section class="four-column-photo-cards four-column-photo-cards--{{ $background }} four-column-photo-cards--cols-{{ $columns }} section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId && $textureTile)
        {{-- Repeated at the tile width (Figma "Tile" fill), so one small file covers any band. --}}
        <span class="four-column-photo-cards__bg four-column-photo-cards__bg--tile" style="background-image: url('{{ esc_url(wp_get_attachment_image_url($bgImageId, 'full')) }}'); background-size: {{ $textureTile }}px auto" aria-hidden="true"></span>
    @elseif ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'four-column-photo-cards__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container four-column-photo-cards__inner">
        @if ($title || $content)
            <div class="four-column-photo-cards__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title four-column-photo-cards__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p>{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <ul class="four-column-photo-cards__list" data-fade-up>
                @foreach ($cards as $card)
                    <li class="four-column-photo-cards__card">
                        @if ($card['imageId'])
                            {{-- Alt text from the Media Library (the photo shows the problem the title names). --}}
                            {!! wp_get_attachment_image((int) $card['imageId'], 'large', false, [
                                'class' => 'four-column-photo-cards__img',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'sizes' => '(min-width: 1200px) 310px, (min-width: 993px) 33vw, (min-width: 500px) 50vw, 100vw',
                            ]) !!}
                        @endif
                        <div class="four-column-photo-cards__body">
                            @if (trim(wp_strip_all_tags($card['title'])) !== '')
                                <h3 class="four-column-photo-cards__card-title">{!! wp_kses($card['title'], $inline) !!}</h3>
                            @endif
                            @if ($card['content'])
                                <p>{!! wp_kses($card['content'], $rich) !!}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
