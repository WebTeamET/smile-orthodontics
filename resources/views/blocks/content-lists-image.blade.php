{{--
  Content + numbered lists + photo (radicle/content-lists-image).
  Figma: Barrington Office "Directions to the Barrington Office" (2:23138).
  Editor: resources/js/editor/content-lists-image.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('content-lists-image-title-'))

<section class="content-lists-image content-lists-image--image-{{ $imagePosition }} content-lists-image--{{ $background }} section-y {{ $className }}" style="--img-h: {{ $imageHeight }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container content-lists-image__inner">
        @if ($imageId)
            <div class="content-lists-image__media" data-fade-up="self">
                {!! wp_get_attachment_image($imageId, 'large', false, [
                    'class' => 'content-lists-image__img',
                    'loading' => 'lazy',
                    'decoding' => 'async',
                    'sizes' => '(min-width: 993px) 616px, 100vw',
                ]) !!}
            </div>
        @endif

        <div class="content-lists-image__content" data-fade-up>
            @if ($title || $content)
                <div class="content-lists-image__copy">
                    @if ($title)
                        <h2 class="section-title content-lists-image__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p>{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @foreach ($groups as $group)
                <div class="content-lists-image__group">
                    @if ($group['title'])
                        <h3 class="h4 content-lists-image__subheading">{!! wp_kses($group['title'], $inline) !!}</h3>
                    @endif
                    @include('partials.bullet-list', ['items' => $group['items'], 'ordered' => true, 'class' => 'content-lists-image__list'])
                </div>
            @endforeach

            @if ($buttons)
                <div class="content-lists-image__buttons">
                    @foreach ($buttons as $button)
                        <a class="btn btn-primary" href="{{ $button['url'] }}" @if ($button['external']) target="_blank" rel="noopener" @endif>{{ wp_strip_all_tags($button['text']) }}@if ($button['external'])<span class="sr-only"> {{ __('(opens in a new tab)', 'radicle') }}</span>@endif</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
