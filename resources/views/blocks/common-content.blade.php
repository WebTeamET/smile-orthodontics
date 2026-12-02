{{--
  Common content band (radicle/common-content): texture background, title, paragraphs and an
  optional Contact Form 7 form. Figma: Community Involvement "Section 2" (2:6027) and "Section 3"
  (2:6045). Editor: resources/js/editor/common-content.block.jsx. Form styles: .cf7-* in utilities.css.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('common-content-title-'))

<section class="common-content common-content--{{ $background }} common-content--{{ $layout }} common-content--texture-{{ $textureBlend }} section-y {{ $className }}" @if ($textureOpacity) style="--texture-opacity: {{ $textureOpacity / 100 }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId && $textureTile)
        {{-- Repeated at the tile width (Figma "Tile" fill), so one sharp file covers any band. --}}
        <span class="common-content__bg common-content__bg--tile" style="background-image: url('{{ esc_url(wp_get_attachment_image_url($bgImageId, 'full')) }}'); background-size: {{ $textureTile }}px auto" aria-hidden="true"></span>
    @elseif ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'common-content__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container">
        <div class="common-content__inner">
            @if ($title || $subtitle || $content)
                <div class="common-content__copy" data-fade-up>
                    @if ($title && $subtitle)
                        <div class="common-content__heading">
                            <h2 class="section-title common-content__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                            <p class="section-subtitle common-content__subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                        </div>
                    @elseif ($title)
                        <h2 class="section-title common-content__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p class="common-content__text">{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @php($list = [
                'items' => $listItems,
                'ordered' => $listStyle === 'number',
                'class' => 'common-content__list common-content__list--' . $listStyle,
            ])
            @if ($listTitle !== '' && $listItems)
                {{-- Intro line + list, spaced as Figma's "list with title" (see .common-content__list-group). --}}
                <div class="common-content__list-group">
                    <p class="common-content__text common-content__list-title">{!! wp_kses($listTitle, $rich) !!}</p>
                    @include('partials.bullet-list', $list)
                </div>
            @else
                @include('partials.bullet-list', $list)
            @endif

            @foreach ($moreSections as $section)
                <div class="common-content__copy common-content__copy--{{ $moreTitleSize }}" data-fade-up>
                    @if ($section['title'] && $moreTitleSize === 'small')
                        <h3 class="h4 common-content__subheading">{!! wp_kses($section['title'], $inline) !!}</h3>
                    @elseif ($section['title'])
                        <h2 class="section-title common-content__title">{!! wp_kses($section['title'], $inline) !!}</h2>
                    @endif
                    @if ($section['content'])
                        <p class="common-content__text">{!! wp_kses($section['content'], $rich) !!}</p>
                    @endif
                </div>
            @endforeach

            @if ($buttons)
                <div class="common-content__buttons" data-fade-up>
                    @foreach ($buttons as $button)
                        <a class="btn {{ $background === 'blue' ? 'btn-light' : 'btn-primary' }}" href="{{ $button['url'] }}">{{ wp_strip_all_tags($button['text']) }}</a>
                    @endforeach
                </div>
            @endif

            @if ($form)
                {{-- Contact Form 7 output (escaped by the plugin). --}}
                <div class="common-content__form">{!! $form !!}</div>
            @endif
        </div>
    </div>
</section>
