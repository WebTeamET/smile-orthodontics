{{--
  FAQ accordions (radicle/faq-accordions). Figma: Traditional Braces "Section 8" (2:6773);
  blue variant with intro + list heading: iTero Scanner "Section 2" (2:19634).
  Items: blocks/faq-item.blade.php. Behaviour: resources/js/accordion.js.
  Editor: resources/js/editor/faq-accordions.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('faq-accordions-title-'))

<section class="faq-accordions faq-accordions--{{ $background }} {{ $itemStyle === 'blue' ? 'faq-accordions--items-blue' : '' }} {{ $textureOpacity ? 'faq-accordions--texture-set' : '' }} section-y {{ $className }}" @if ($textureOpacity) style="--texture-opacity: {{ $textureOpacity / 100 }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @php([$bgSrc, $bgW, $bgH] = $bgImageId ? (wp_get_attachment_image_src($bgImageId, 'full') ?: ['', 0, 0]) : ['', 0, 0])
    @if ($bgSrc)
        {{-- The texture covers the whole band as Figma's image fill. Always the full file (no srcset):
             it's drawn wider than the screen, so a screen-sized copy would blur it. accordion.js pins
             its height (data-stable-bg) so it never moves or zooms when answers open and close. --}}
        <img class="faq-accordions__bg" src="{{ $bgSrc }}" width="{{ $bgW }}" height="{{ $bgH }}" alt="" aria-hidden="true" loading="lazy" decoding="async" data-stable-bg>
    @endif

    <div class="site-container">
        <div class="faq-accordions__inner {{ $content ? 'faq-accordions__inner--intro' : '' }}">
            @if ($title || $content)
                <div class="faq-accordions__header" data-fade-up>
                    @if ($title)
                        <h2 class="section-title faq-accordions__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p class="faq-accordions__text">{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @if (trim($items) !== '')
                <div class="faq-accordions__group">
                    @if ($listTitle)
                        <h3 class="faq-accordions__list-title" data-fade-up>{!! wp_kses($listTitle, $inline) !!}</h3>
                    @endif
                    {{-- Rendered radicle/faq-item blocks. --}}
                    <div class="faq-accordions__list">{!! $items !!}</div>
                </div>
            @endif

            @if ($afterContent)
                <p class="faq-accordions__text faq-accordions__after" data-fade-up="self">{!! wp_kses($afterContent, $rich) !!}</p>
            @endif
        </div>
    </div>
</section>
