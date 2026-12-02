{{--
  Image left + content + buttons (radicle/img-left-content-buttons).
  Figma: Inner Page - About Us, "Section 2" (2:5720). Editor: resources/js/editor/img-left-content-buttons.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('img-left-content-buttons-title-'))

<section class="img-left-content-buttons img-left-content-buttons--{{ $imageLayout }} img-left-content-buttons--image-{{ $imagePosition }} img-left-content-buttons--{{ $background }} img-left-content-buttons--texture-{{ $textureBlend }} section-y {{ $className }}" style="@if ($imageLayout === 'equal')--img-h: {{ $imageHeight }};@endif @if ($imageLayout === 'landscape' && $photoHeight)--photo-h: {{ $photoHeight }}px;@endif --texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId && $textureTile)
        {{-- Repeated at the tile width (Figma "Tile" fill), so one small file covers any band. --}}
        <span class="img-left-content-buttons__bg img-left-content-buttons__bg--tile" style="background-image: url('{{ esc_url(wp_get_attachment_image_url($bgImageId, 'full')) }}'); background-size: {{ $textureTile }}px auto" aria-hidden="true"></span>
    @elseif ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'img-left-content-buttons__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif
    <div class="site-container img-left-content-buttons__inner">
        @if ($imageId)
            <div class="img-left-content-buttons__media" data-fade-up="self" @if ($video) data-video-embed data-embed-type="{{ $video['type'] }}" data-embed-src="{{ $video['src'] }}" data-embed-title="{{ wp_strip_all_tags($title) }}" @endif>
                {!! wp_get_attachment_image($imageId, 'large', false, [
                    'class' => 'img-left-content-buttons__img',
                    'loading' => 'lazy',
                    'decoding' => 'async',
                    'sizes' => $imageLayout === 'landscape' ? '(min-width: 993px) 560px, 100vw' : '(min-width: 993px) 620px, 100vw',
                ]) !!}
                @if ($video)
                    {{-- The player loads only when pressed (resources/js/video-embed.js). --}}
                    <button type="button" class="video-embed__play" data-video-play aria-label="{{ sprintf(__('Play video: %s', 'radicle'), wp_strip_all_tags($title)) }}">
                        <img class="video-embed__icon" src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/play-button.svg') }}" width="75" height="75" alt="" aria-hidden="true">
                    </button>
                @endif
            </div>
        @endif

        <div class="img-left-content-buttons__content" data-fade-up>
            <div class="flex flex-col gap-28">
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
                    <p>{!! wp_kses($content, $rich) !!}</p>
                @endif
                @include('partials.bullet-list', ['items' => $listItems])
                @if ($subheading || $footnote)
                    <div class="flex flex-col gap-20">
                        @if ($subheading)
                            <h3 class="h4">{!! wp_kses($subheading, $inline) !!}</h3>
                        @endif
                        @if ($footnote)
                            <p>{!! wp_kses($footnote, $rich) !!}</p>
                        @endif
                    </div>
                @endif
            </div>
            @if ($buttons)
                <div class="img-left-content-buttons__buttons">
                    @foreach ($buttons as $button)
                        {{-- White on the Blue band (Early Treatment "Your First Visit"), as common-content. --}}
                        <a class="btn {{ $background === 'blue' ? 'btn-light' : 'btn-primary' }}" href="{{ $button['url'] }}">{{ wp_strip_all_tags($button['text']) }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
