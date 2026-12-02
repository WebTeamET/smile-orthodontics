{{--
  Before & after block (radicle/before-after-wrap). Figma: homepage "Section 6" (desktop 2:2434,
  mobile 2:3866) + interaction frames 2:3329. Behaviour: resources/js/before-after.js.
  Editor: resources/js/editor/before-after-wrap.block.jsx.

  The "after" photo is the base; the "before" photo sits on top, clipped to the left of the
  divider (--pos). Each label belongs to its photo, so it hides when the divider passes it.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($headingId = wp_unique_id('before-after-wrap-title-'))
{{-- Alt text: the image's Media Library alt, else the fallback ("Before/After treatment"). smileorthodontics.com forces alt="". --}}
@php($img = fn ($id, $class, $fallbackAlt) => wp_get_attachment_image($id, 'large', false, ['class' => $class, 'alt' => trim((string) get_post_meta($id, '_wp_attachment_image_alt', true)) ?: $fallbackAlt, 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(min-width: 1060px) 960px, 100vw']))

<section class="before-after-wrap before-after-wrap--{{ $background }} section-y {{ $className }}" @if ($textureOpacity) style="--texture-opacity: {{ $textureOpacity / 100 }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId && $textureOpacity)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'before-after-wrap__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif
    <div class="site-container before-after-wrap__inner">
        <div class="before-after-wrap__copy" data-fade-up>
            @if ($title || $subtitle)
                <div class="flex flex-col gap-10">
                    @if ($title)
                        <h2 class="section-title before-after-wrap__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($subtitle)
                        <p class="section-subtitle before-after-wrap__subtitle">{!! wp_kses($subtitle, $inline) !!}</p>
                    @endif
                </div>
            @endif
            @if ($content)
                <p class="before-after-wrap__text">{!! wp_kses($content, $inline) !!}</p>
            @endif
        </div>

        <div class="before-after-wrap__media" data-fade-up>
            @if ($cases)
                {{-- One or more cases; with two or more, the arrows step through them (before-after.js). --}}
                <div class="before-after-wrap__cases" @if (count($cases) > 1) data-before-after-cases @endif>
                    {{-- Cases sit side by side in a track that slides left / right; off-screen ones are inert. --}}
                    <div class="before-after-wrap__viewport">
                    <div class="before-after-wrap__track" data-cases-track>
                    @foreach ($cases as $i => $case)
                        <div class="before-after-wrap__compare {{ $startPosition < 30 ? 'hide-before' : '' }} {{ $startPosition > 70 ? 'hide-after' : '' }}" data-before-after style="--pos: {{ $startPosition }}%" @if ($i) inert aria-hidden="true" @endif>
                            <div class="before-after-wrap__layer">
                                {!! $img($case['after'], 'before-after-wrap__img', __('After treatment', 'radicle')) !!}
                                @if ($afterLabel)
                                    <span class="before-after-wrap__label before-after-wrap__label--after" aria-hidden="true">{{ $afterLabel }}</span>
                                @endif
                            </div>
                            <div class="before-after-wrap__layer before-after-wrap__layer--before">
                                {!! $img($case['before'], 'before-after-wrap__img', __('Before treatment', 'radicle')) !!}
                                @if ($beforeLabel)
                                    <span class="before-after-wrap__label" aria-hidden="true">{{ $beforeLabel }}</span>
                                @endif
                            </div>

                            <span class="before-after-wrap__divider" aria-hidden="true">
                                <span class="before-after-wrap__handle">
                                    <x-icon-chevron-right class="before-after-wrap__chevron before-after-wrap__chevron--left" />
                                    <x-icon-chevron-right class="before-after-wrap__chevron" />
                                </span>
                            </span>

                            {{-- Keyboard + screen readers: a real slider. Mouse/touch dragging is handled in JS. --}}
                            <input class="before-after-wrap__range" type="range" min="0" max="100" step="1"
                                value="{{ $startPosition }}" data-before-after-range
                                aria-label="{{ sprintf(__('Compare %1$s and %2$s photos', 'radicle'), $beforeLabel ?: __('before', 'radicle'), $afterLabel ?: __('after', 'radicle')) }}{{ count($cases) > 1 ? sprintf(__(', case %1$d of %2$d', 'radicle'), $i + 1, count($cases)) : '' }}"
                                aria-valuetext="{{ sprintf(__('%d%% before photo', 'radicle'), $startPosition) }}">
                        </div>
                    @endforeach
                    </div>
                    </div>

                    @if (count($cases) > 1)
                        {{-- Desktop: Figma's chevron circles beside the photo. Tablet / phone: the card sliders'
                             40px arrow buttons, centred under the photo (CSS swaps the icons). --}}
                        <button type="button" class="before-after-wrap__arrow before-after-wrap__arrow--prev" data-cases-prev aria-label="{{ __('Previous case', 'radicle') }}">
                            <x-icon-chevron-right class="before-after-wrap__arrow-icon" />
                            <x-icon-arrow-left class="before-after-wrap__arrow-icon--small" />
                        </button>
                        <button type="button" class="before-after-wrap__arrow before-after-wrap__arrow--next" data-cases-next aria-label="{{ __('Next case', 'radicle') }}">
                            <x-icon-chevron-right class="before-after-wrap__arrow-icon" />
                            <x-icon-arrow-left class="before-after-wrap__arrow-icon--small" />
                        </button>
                        <p class="sr-only" aria-live="polite" data-cases-status></p>
                    @endif
                </div>
            @endif

            @if ($buttonText && $buttonUrl)
                <a class="btn btn-primary" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
            @endif
        </div>
    </div>
</section>
