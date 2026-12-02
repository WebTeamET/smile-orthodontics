{{--
  Blue image-left + content block (radicle/blue-left-img-with-content). Figma: homepage "Section 2" (desktop 2:2344, mobile 2:3731).
  Editor: resources/js/editor/blue-left-img-with-content.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('blue-left-img-with-content-title-'))

<section class="blue-left-img-with-content section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container blue-left-img-with-content__inner">
        @if ($imageId)
            {{-- data-fade-early: the photo fades in as soon as it enters the screen (no blank wait). --}}
            <div class="blue-left-img-with-content__media" data-fade-up="self" data-fade-early>
                {!! wp_get_attachment_image($imageId, 'large', false, [
                    'class' => 'blue-left-img-with-content__img',
                    'loading' => 'lazy',
                    'decoding' => 'async',
                    'sizes' => '(min-width: 993px) 50vw, 100vw',
                ]) !!}
            </div>
        @endif

        <div class="blue-left-img-with-content__content" data-fade-up>
            <div class="flex flex-col gap-28">
                @if ($title)
                    <h2 class="section-title blue-left-img-with-content__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="blue-left-img-with-content__text">{!! wp_kses($content, $inline) !!}</p>
                @endif
            </div>
            @if ($buttonText && $buttonUrl)
                <a class="btn btn-light blue-left-img-with-content__btn" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
            @endif
        </div>
    </div>
</section>
