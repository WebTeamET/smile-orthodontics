{{--
  Video tour (radicle/video-tour). Figma: Barrington Office "Video tour" (2:23116).
  Behaviour: resources/js/video-tour.js. Editor: resources/js/editor/video-tour.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('video-tour-title-'))

<section class="video-tour video-tour--{{ $background }} section-y {{ $className }}" @if ($textureUrl) style="--band-texture: url('{{ esc_url($textureUrl) }}')" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container">
        <div class="video-tour__inner">
            @if ($title || $content)
                <div class="video-tour__copy" data-fade-up>
                    @if ($title)
                        <h2 class="section-title video-tour__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p>{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @if ($videoUrl)
                {{-- playsinline: iPhone plays it in the page, not full screen. preload="none": nothing
                     downloads until the visitor presses play. The button covers the whole video, so a
                     tap anywhere plays or pauses it. --}}
                <div class="video-tour__player" data-video-tour data-fade-up>
                    <video class="video-tour__video" src="{{ $videoUrl }}" @if ($posterUrl) poster="{{ $posterUrl }}" @endif preload="none" playsinline webkit-playsinline></video>
                    <button type="button" class="video-tour__toggle" data-video-toggle aria-label="{{ __('Play video', 'radicle') }}" data-label-play="{{ __('Play video', 'radicle') }}" data-label-pause="{{ __('Pause video', 'radicle') }}">
                        {{-- Figma's play icon as one SVG file (Blue 3 circle, white triangle). --}}
                        <img class="video-tour__play" src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/icons/play-button.svg') }}" width="75" height="75" alt="" aria-hidden="true">
                    </button>
                </div>
            @elseif ($posterUrl)
                <img class="video-tour__poster" src="{{ $posterUrl }}" alt="{{ $posterAlt }}" loading="lazy" decoding="async">
            @endif
        </div>
    </div>
</section>
