{{--
  Numbered steps (radicle/steps-process). Figma: Invisalign "Steps In The Invisalign Process" (2:7836);
  Snow / white bands, 4 per row, text-only steps: First Visit "Making A Plan" (2:21487) and
  "What To Expect During Your Exam" (2:21606).
  Editor: resources/js/editor/steps-process.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('steps-process-title-'))

<section class="steps-process steps-process--{{ $background }} steps-process--cols-{{ $columns }} section-y {{ $className }}" @if ($textureOpacity) style="--texture-opacity: {{ $textureOpacity / 100 }}" @endif @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'steps-process__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container steps-process__inner">
        @if ($title || $content)
            <div class="steps-process__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title steps-process__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="steps-process__text {{ $centerText ? 'steps-process__text--center' : '' }}">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($steps)
            {{-- Ordered list: the order is the content; the visible number is decorative. --}}
            <ol class="steps-process__list" data-fade-up>
                @foreach ($steps as $i => $step)
                    <li class="steps-process__card">
                        <span class="steps-process__number" aria-hidden="true"><span class="steps-process__digit">{{ $i + 1 }}</span></span>
                        <div class="steps-process__body">
                            @if (trim(wp_strip_all_tags($step['title'])) !== '')
                                <h3 class="steps-process__card-title">{!! wp_kses($step['title'], $inline) !!}</h3>
                            @endif
                            @if ($step['content'])
                                <p>{!! wp_kses($step['content'], $rich) !!}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif

        @if ($buttonText && $buttonUrl)
            <a class="btn btn-light" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
        @endif
    </div>
</section>
