{{--
  Testimonials (radicle/testimonials). Figma: Barrington Office "Section 2" (2:23047).
  Editor: resources/js/editor/testimonials.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('testimonials-title-'))

<section class="testimonials section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($textureId)
        {!! wp_get_attachment_image($textureId, 'full', false, [
            'class' => 'testimonials__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container testimonials__inner">
        @if ($title)
            <h2 class="section-title testimonials__title" id="{{ $headingId }}" data-fade-up>{!! wp_kses($title, $inline) !!}</h2>
        @endif

        @if ($items)
            <ul class="testimonials__list" data-fade-up>
                @foreach ($items as $item)
                    <li class="testimonials__card">
                        <figure class="testimonials__figure">
                            <x-icon-quote class="testimonials__quote" aria-hidden="true" />
                            <blockquote class="testimonials__text">
                                <p>{!! wp_kses($item['quote'], $inline) !!}</p>
                            </blockquote>
                            <x-icon-quote class="testimonials__quote testimonials__quote--end" aria-hidden="true" />
                            @if ($item['name'])
                                <figcaption class="testimonials__name">{!! wp_kses($item['name'], $inline) !!}</figcaption>
                            @endif
                        </figure>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
