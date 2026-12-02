{{--
  Image + content zigzag cards (radicle/image-content-zigzag). Figma: Inner Page - Treatments
  "Section 3" (2:6313). Editor: resources/js/editor/image-content-zigzag.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('image-content-zigzag-title-'))

@php($style = trim(($textureOpacity ? '--texture-opacity: '.($textureOpacity / 100).';' : '').($photoHeight ? ' --photo-h: '.$photoHeight.'px;' : '')))

<section class="image-content-zigzag image-content-zigzag--{{ $background }} image-content-zigzag--texture-{{ $textureBlend }} image-content-zigzag--align-{{ $align }} {{ $tallPhotos ? 'image-content-zigzag--tall-photos' : '' }} section-y {{ $className }}" @if ($style) style="{{ $style }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @php([$bgSrc, $bgW, $bgH] = $bgImageId ? (wp_get_attachment_image_src($bgImageId, 'full') ?: ['', 0, 0]) : ['', 0, 0])
    @if ($bgSrc && $textureTile)
        {{-- Repeated at the tile width (Figma "Tile" fill), so one sharp file covers any band. --}}
        <span class="image-content-zigzag__bg image-content-zigzag__bg--tile" style="background-image: url('{{ esc_url($bgSrc) }}'); background-size: {{ $textureTile }}px auto" aria-hidden="true"></span>
    @elseif ($bgSrc)
        {{-- Always the full file (no srcset), as the FAQ textures: the band is much taller than the
             texture's shape, so it's drawn far wider than the screen and a screen-sized copy would blur. --}}
        <img class="image-content-zigzag__bg" src="{{ $bgSrc }}" width="{{ $bgW }}" height="{{ $bgH }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
    @endif

    <div class="site-container flex flex-col gap-55">
        @if ($title || $content)
            <div class="image-content-zigzag__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title image-content-zigzag__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="image-content-zigzag__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($items)
            <div class="image-content-zigzag__list">
                @foreach ($items as $i => $item)
                    {{-- Odd cards put the photo on the right (Figma). --}}
                    <article class="image-content-zigzag__card {{ $i % 2 ? 'is-reversed' : '' }}" data-fade-up>
                        @if ($item['imageId'])
                            <div class="image-content-zigzag__media">
                                {!! wp_get_attachment_image((int) $item['imageId'], 'large', false, [
                                    'class' => 'image-content-zigzag__img',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                    'sizes' => '(min-width: 993px) 580px, 100vw',
                                ]) !!}
                            </div>
                        @endif
                        <div class="image-content-zigzag__body">
                            @if ($item['title'])
                                <h3 class="h4 image-content-zigzag__card-title">{!! wp_kses($item['title'], $inline) !!}</h3>
                            @endif
                            @if ($item['content'])
                                <p>{!! wp_kses($item['content'], $rich) !!}</p>
                            @endif
                            @if ($item['buttonText'] && $item['buttonUrl'])
                                <a class="btn btn-primary" href="{{ $item['buttonUrl'] }}">
                                    {{ wp_strip_all_tags($item['buttonText']) }}
                                    @if ($item['title'])
                                        <span class="sr-only">{{ sprintf(__('about %s', 'radicle'), wp_strip_all_tags($item['title'])) }}</span>
                                    @endif
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
