{{--
  Image gallery (radicle/image-gallery). Figma: Barrington Office "Section 6" (2:23012).
  Behaviour: resources/js/slider.js (initGallerySliders). Editor: resources/js/editor/image-gallery.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('image-gallery-title-'))

<section class="image-gallery image-gallery--{{ $background }} section-y {{ $className }}" @if ($textureUrl) style="--band-texture: url('{{ esc_url($textureUrl) }}')" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container">
        <div class="image-gallery__inner">
            @if ($title || $content)
                <div class="image-gallery__copy" data-fade-up>
                    @if ($title)
                        <h2 class="section-title image-gallery__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p>{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @if ($images)
                <div class="image-gallery__gallery" data-gallery-slider data-fade-up>
                    <div class="image-gallery__main swiper" data-gallery-main>
                        <div class="swiper-wrapper">
                            @foreach ($images as $i => $id)
                                <div class="swiper-slide image-gallery__slide">
                                    {!! wp_get_attachment_image($id, 'large', false, [
                                        'class' => 'image-gallery__img',
                                        'loading' => $i ? 'lazy' : 'eager',
                                        'decoding' => 'async',
                                        'sizes' => '(min-width: 1200px) 1000px, 100vw',
                                    ]) !!}
                                </div>
                            @endforeach
                        </div>
                        @if (count($images) > 1)
                            <button type="button" class="image-gallery__arrow image-gallery__arrow--prev" data-gallery-prev aria-label="{{ __('Previous photo', 'radicle') }}">
                                <x-icon-chevron-right class="image-gallery__arrow-icon" />
                            </button>
                            <button type="button" class="image-gallery__arrow image-gallery__arrow--next" data-gallery-next aria-label="{{ __('Next photo', 'radicle') }}">
                                <x-icon-chevron-right class="image-gallery__arrow-icon" />
                            </button>
                        @endif
                    </div>

                    @if (count($images) > 1)
                        {{-- Thumbnails pick the slide; hidden from screen readers (the arrows and the slides already do this). --}}
                        <div class="image-gallery__thumbs swiper" data-gallery-thumbs aria-hidden="true">
                            <div class="swiper-wrapper">
                                @foreach ($images as $id)
                                    <div class="swiper-slide image-gallery__thumb">
                                        {!! wp_get_attachment_image($id, 'thumbnail', false, ['class' => 'image-gallery__thumb-img', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async']) !!}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
