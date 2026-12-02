{{--
  Blue FAQ section (radicle/bg-blue-faq-section). Figma: Inner Page - About Us "Section 1" (2:5735).
  Behaviour: resources/js/accordion.js. Editor: resources/js/editor/bg-blue-faq-section.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($uid = wp_unique_id('faq-'))

<section class="bg-blue-faq-section section-y {{ $className }}" @if ($title) aria-labelledby="{{ $uid }}-title" @endif>
    @php([$bgSrc, $bgW, $bgH] = $bgImageId ? (wp_get_attachment_image_src($bgImageId, 'full') ?: ['', 0, 0]) : ['', 0, 0])
    @if ($bgSrc)
        {{-- Always the full file (no srcset): the texture is drawn wider than the screen, so a
             screen-sized copy would blur it. accordion.js pins its height (data-stable-bg). --}}
        <img class="bg-blue-faq-section__bg" src="{{ $bgSrc }}" width="{{ $bgW }}" height="{{ $bgH }}" alt="" aria-hidden="true" loading="lazy" decoding="async" data-stable-bg>
    @endif

    <div class="site-container">
        <div class="bg-blue-faq-section__inner">
            <div class="bg-blue-faq-section__copy" data-fade-up>
                @if ($title || $subtitle)
                    <div class="flex flex-col gap-10">
                        @if ($title)
                            <h2 class="section-title bg-blue-faq-section__title" id="{{ $uid }}-title">{!! wp_kses($title, $inline) !!}</h2>
                        @endif
                        @if ($subtitle)
                            <p class="section-subtitle bg-blue-faq-section__subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                        @endif
                    </div>
                @endif
                @if ($content)
                    <p class="bg-blue-faq-section__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>

            @if ($items)
                <div class="bg-blue-faq-section__list">
                    @foreach ($items as $i => $item)
                        @php($open = $firstOpen && $i === 0)
                        <div class="bg-blue-faq-section__item {{ $open ? 'is-open' : '' }}" data-accordion-item>
                            <h3 class="bg-blue-faq-section__heading">
                                <button type="button" class="bg-blue-faq-section__toggle" id="{{ $uid }}-{{ $i }}-toggle" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $uid }}-{{ $i }}" data-accordion-toggle>
                                    {{-- A space after each <br>: below 1024px the break is hidden (utilities.css), and without it the words ran together. --}}
                                    <span class="bg-blue-faq-section__question">{!! preg_replace('/<br\s*\/?>\s*/i', '<br> ', wp_kses($item['title'], $inline)) !!}</span>
                                    <x-icon-caret class="bg-blue-faq-section__caret" />
                                </button>
                            </h3>
                            <div class="bg-blue-faq-section__panel" id="{{ $uid }}-{{ $i }}" role="region" aria-labelledby="{{ $uid }}-{{ $i }}-toggle" @unless ($open) hidden @endunless>
                                <div class="bg-blue-faq-section__answer">
                                    <p>{!! wp_kses($item['content'], $rich) !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
