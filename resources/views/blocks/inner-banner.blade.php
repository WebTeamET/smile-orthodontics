{{--
  Inner page banner (radicle/inner-banner). Figma: "Header - IP" (Inner Page - About Us, 2:5541).
  Editor: resources/js/editor/inner-banner.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])

<section class="inner-banner {{ $className }}" style="--inner-overlay: {{ $overlay }}; --inner-focus-m: {{ $mobileFocus }}%">
    <div class="inner-banner__media" aria-hidden="true">
        @if ($imageId)
            {{-- Blurred 32px copy (inline, ~1 KB) shown while the photo downloads, instead of grey. --}}
            @if ($placeholder = \App\Support\ImagePlaceholder::uri((int) $imageId))
                <img class="inner-banner__img media-placeholder" src="{{ $placeholder }}" alt="" aria-hidden="true">
            @endif
            {{-- First paint of the page (LCP): load right away. --}}
            {!! wp_get_attachment_image($imageId, 'full', false, [
                'class' => 'inner-banner__img',
                'alt' => '',
                'loading' => 'eager',
                'fetchpriority' => 'high',
                'decoding' => 'async',
                'sizes' => '100vw',
            ]) !!}
        @endif
        <span class="inner-banner__overlay"></span>
    </div>

    <div class="site-container inner-banner__content">
        <div class="inner-banner__copy" data-fade-up>
            <span class="inner-banner__bar" aria-hidden="true"></span>
            <h1 class="inner-banner__title">{!! wp_kses($title, $inline) !!}</h1>
        </div>
    </div>
</section>
