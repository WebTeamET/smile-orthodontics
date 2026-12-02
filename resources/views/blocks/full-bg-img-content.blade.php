{{--
  Full background image + content block (radicle/full-bg-img-content).
  Figma: homepage "Section 5" (desktop 2:2544, mobile 2:3903).
  Editor: resources/js/editor/full-bg-img-content.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('full-bg-img-content-title-'))

<section class="full-bg-img-content full-bg-img-content--{{ $imageStyle }} full-bg-img-content--bg-{{ $background }} {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($imageId)
        {{-- Decorative background: phones get the portrait version when one is set. --}}
        <picture class="full-bg-img-content__bg" aria-hidden="true">
            @if ($mobileImageId && ($mobile = wp_get_attachment_image_src($mobileImageId, 'large')))
                {{-- width/height: the portrait's own ratio (the <img> below carries the landscape one). --}}
                <source media="(max-width: 768px)"
                    srcset="{{ wp_get_attachment_image_srcset($mobileImageId, 'large') ?: $mobile[0] }}"
                    sizes="107vw" width="{{ $mobile[1] }}" height="{{ $mobile[2] }}">
            @endif
            {!! wp_get_attachment_image($imageId, 'full', false, [
                'class' => 'full-bg-img-content__img',
                'alt' => '',
                'loading' => 'lazy',
                'decoding' => 'async',
                'sizes' => '(min-width: 769px) 78vw, 100vw',
            ]) !!}
        </picture>
    @endif

    <div class="site-container full-bg-img-content__inner">
        <div class="full-bg-img-content__content" data-fade-up>
            <div class="flex flex-col gap-28">
                <div class="flex flex-col items-start gap-20">
                    @if ($showBar)
                        <span class="full-bg-img-content__bar" aria-hidden="true"></span>
                    @endif
                    <div class="flex w-full flex-col gap-10">
                        @if ($title)
                            <h2 class="section-title full-bg-img-content__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                        @endif
                        @if ($subtitle)
                            <p class="section-subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                        @endif
                    </div>
                </div>
                @if ($content)
                    <p>{!! wp_kses($content, $rich) !!}</p>
                @endif
                @include('partials.bullet-list', ['items' => $listItems])
            </div>
            @if ($form)
                {{-- Contact Form 7 (Appointments "Request A Consultation"); styles in utilities.css. --}}
                <div class="full-bg-img-content__form">{!! $form !!}</div>
            @endif
            @if (($buttonText && $buttonUrl) || $moreButtons)
                <div class="full-bg-img-content__buttons">
                    @if ($buttonText && $buttonUrl)
                        <a class="btn btn-primary" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
                    @endif
                    @foreach ($moreButtons as $button)
                        <a class="btn btn-primary" href="{{ $button['url'] }}">{{ wp_strip_all_tags($button['text']) }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
