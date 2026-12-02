{{--
  Content + icon list block (radicle/content-with-icon-list). Figma: homepage "Section 3" (desktop 2:2379, mobile 2:3775).
  Editor: resources/js/editor/content-with-icon-list.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('content-with-icon-list-title-'))

<section class="content-with-icon-list section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container content-with-icon-list__inner">
        <div class="content-with-icon-list__content" data-fade-up>
            <div class="flex flex-col gap-28">
                @if ($title)
                    <h2 class="section-title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="content-with-icon-list__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
            @if ($buttonText && $buttonUrl)
                <a class="btn btn-primary" href="{{ $buttonUrl }}">{{ wp_strip_all_tags($buttonText) }}</a>
            @endif
        </div>

        @if ($cards)
            <ul class="content-with-icon-list__list" data-fade-up>
                @foreach ($cards as $card)
                    <li class="content-with-icon-list__card">
                        <x-icon-tooth class="content-with-icon-list__icon" />
                        @if ($card['title'])
                            <h3 class="content-with-icon-list__card-title">{!! wp_kses($card['title'], $inline) !!}</h3>
                        @endif
                        @if ($card['text'])
                            <p class="content-with-icon-list__card-text">{!! wp_kses($card['text'], $inline) !!}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
