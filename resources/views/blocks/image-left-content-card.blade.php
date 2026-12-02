{{--
  Image left + content card block (radicle/image-left-content-card).
  Figma: homepage "Section 4" (desktop 2:2422, mobile 2:3854).
  Editor: resources/js/editor/image-left-content-card.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('image-left-content-card-title-'))

@php($style = trim(($textureOpacity ? '--texture-opacity: '.($textureOpacity / 100).';' : '').($imageWidth ? ' --img-w: '.$imageWidth.'%;' : '')))

<section class="image-left-content-card image-left-content-card--image-{{ $imagePosition }} image-left-content-card--texture-{{ $textureBlend }} {{ $imageWidth ? 'image-left-content-card--narrow-image' : '' }} {{ $className }}" @if ($style) style="{{ $style }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'image-left-content-card__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif
    <div class="site-container">
        <div class="image-left-content-card__card">
            @if ($imageId)
                <div class="image-left-content-card__media">
                    {!! wp_get_attachment_image($imageId, 'large', false, [
                        'class' => 'image-left-content-card__img',
                        'loading' => 'lazy',
                        'decoding' => 'async',
                        'sizes' => $imageWidth ? '(min-width: 993px) '.$imageWidth.'vw, 100vw' : '(min-width: 993px) 656px, 100vw',
                    ]) !!}
                </div>
            @endif

            <div class="image-left-content-card__content" data-fade-up>
                <div class="flex flex-col gap-28">
                    @if ($title)
                        <h2 class="section-title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p>{!! wp_kses($content, $rich) !!}</p>
                    @endif
                    @include('partials.bullet-list', ['items' => $listItems, 'class' => 'image-left-content-card__list'])
                </div>
                @if ($moreButtons)
                    <div class="image-left-content-card__buttons">
                        @if ($buttonText && $buttonUrl)
                            <a class="btn btn-primary" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
                        @endif
                        @foreach ($moreButtons as $button)
                            <a class="btn btn-primary" href="{{ $button['url'] }}">{{ wp_strip_all_tags($button['text']) }}</a>
                        @endforeach
                    </div>
                @elseif ($buttonText && $buttonUrl)
                    <a class="btn btn-primary" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
