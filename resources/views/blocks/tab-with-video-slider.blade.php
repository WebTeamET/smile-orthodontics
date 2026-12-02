{{--
  Tabs + video slider (radicle/tab-with-video-slider). Figma: Patient Care Videos "Section 2" (2:29776).
  Behaviour: resources/js/video-slider.js. Editor: resources/js/editor/tab-with-video-slider.block.jsx.

  Each slide's data-pos is its place around the current video (0 = current, ±1 / ±2 = the smaller
  ones on each side); the CSS draws it from that, so the slider looks right before the script runs.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($uid = wp_unique_id('video-slider-'))
@php($count = count($videos))

<section class="tab-with-video-slider section-y {{ $className }}" @if ($title) aria-labelledby="{{ $uid }}-title" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'tab-with-video-slider__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container tab-with-video-slider__inner">
        @if ($title || $content)
            <div class="tab-with-video-slider__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title tab-with-video-slider__title" id="{{ $uid }}-title">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="tab-with-video-slider__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($videos)
            <div class="tab-with-video-slider__slider" data-video-slider data-fade-up>
                @if ($count > 1)
                    {{-- Tabs pick the video; arrow keys move between them (video-slider.js). --}}
                    <div class="tab-with-video-slider__tabs" role="tablist" aria-label="{{ __('Videos', 'radicle') }}">
                        @foreach ($videos as $i => $video)
                            <button type="button" class="btn tab-with-video-slider__tab" role="tab" id="{{ $uid }}-tab-{{ $i }}" aria-selected="{{ $i ? 'false' : 'true' }}" aria-controls="{{ $uid }}-panel-{{ $i }}" @if ($i) tabindex="-1" @endif data-video-tab>{{ $video['label'] }}</button>
                        @endforeach
                    </div>
                @endif

                {{-- Only the current video is exposed to screen readers and the keyboard; the side ones
                     are previews (clicking one makes it the current video). --}}
                <div class="tab-with-video-slider__stage" data-video-stage>
                    @foreach ($videos as $i => $video)
                        <div class="tab-with-video-slider__slide" data-video-slide data-pos="{{ $positions[$i] }}" data-label="{{ $video['label'] }}"
                            @if ($video['embed']) data-embed-type="{{ $video['embed']['type'] }}" data-embed-src="{{ $video['embed']['src'] }}" @endif
                            @if ($positions[$i] !== 0) aria-hidden="true" @endif>
                            @if ($video['posterId'])
                                {!! wp_get_attachment_image($video['posterId'], 'large', false, [
                                    'class' => 'tab-with-video-slider__poster',
                                    'alt' => '',
                                    'loading' => abs($positions[$i]) > 1 ? 'lazy' : 'eager',
                                    'decoding' => 'async',
                                    'draggable' => 'false',
                                    'sizes' => '(min-width: 1200px) 770px, 100vw',
                                ]) !!}
                            @endif
                            @if ($video['embed'])
                                {{-- The player loads only when pressed (no YouTube requests before that). --}}
                                <button type="button" class="tab-with-video-slider__play" data-video-play aria-label="{{ sprintf(__('Play video: %s', 'radicle'), $video['label']) }}" @if ($positions[$i] !== 0) tabindex="-1" @endif>
                                    <img class="tab-with-video-slider__play-icon" src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/play-button.svg') }}" width="75" height="75" alt="" aria-hidden="true" draggable="false">
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="tab-with-video-slider__footer">
                    {{-- All captions share one grid cell, so the band keeps the tallest one's height and
                         nothing below moves when the video changes. --}}
                    <div class="tab-with-video-slider__captions">
                        @foreach ($videos as $i => $video)
                            <div class="tab-with-video-slider__caption {{ $i ? '' : 'is-active' }}" id="{{ $uid }}-panel-{{ $i }}" data-video-caption
                                @if ($count > 1) role="tabpanel" aria-labelledby="{{ $uid }}-tab-{{ $i }}" @endif>
                                <h3 class="tab-with-video-slider__caption-title">{!! wp_kses($video['title'], $inline) !!}</h3>
                                @if ($video['content'])
                                    <p>{!! wp_kses($video['content'], $rich) !!}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($count > 1)
                        {{-- Desktop: Figma's 69px chevron circles either side of the caption. Below 1200px:
                             the card sliders' 40px arrow buttons in a row under it (CSS swaps the icons). --}}
                        <button type="button" class="tab-with-video-slider__arrow tab-with-video-slider__arrow--prev" data-video-prev aria-label="{{ __('Previous video', 'radicle') }}">
                            <x-icon-chevron-right class="tab-with-video-slider__arrow-icon" />
                            <x-icon-arrow-left class="tab-with-video-slider__arrow-icon--small" />
                        </button>
                        <button type="button" class="tab-with-video-slider__arrow tab-with-video-slider__arrow--next" data-video-next aria-label="{{ __('Next video', 'radicle') }}">
                            <x-icon-chevron-right class="tab-with-video-slider__arrow-icon" />
                            <x-icon-arrow-left class="tab-with-video-slider__arrow-icon--small" />
                        </button>
                        <p class="sr-only" aria-live="polite" data-video-status></p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
