{{--
  Full-width photo strip (radicle/full-width-image). Figma: First Visit office photos (2:21605).
  Alt text comes from the media library (empty there = decorative).
  Editor: resources/js/editor/full-width-image.block.jsx.
--}}
<figure class="full-width-image {{ $className }}" style="--strip-h: {{ $height }}px; --strip-h-m: {{ $mobileHeight }}px; --strip-focus: {{ $focusX }}% {{ $focusY }}%">
    {!! wp_get_attachment_image($imageId, 'full', false, [
        'class' => 'full-width-image__img',
        'loading' => 'lazy',
        'decoding' => 'async',
        'sizes' => '100vw',
    ]) !!}
</figure>
