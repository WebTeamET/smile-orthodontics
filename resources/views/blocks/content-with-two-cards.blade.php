{{--
  Content with two cards (radicle/content-with-two-cards). Figma: Comprehensive Orthodontics Treatment
  "Who Is Comprehensive Treatment Right For?" (2:27106). Editor: resources/js/editor/content-with-two-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('content-with-two-cards-title-'))

<section class="content-with-two-cards content-with-two-cards--{{ $background }} content-with-two-cards--text-{{ $textAlign }} section-y {{ $className }}" style="--texture-opacity: {{ $textureOpacity / 100 }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    @if ($bgImageId)
        {!! wp_get_attachment_image($bgImageId, 'full', false, [
            'class' => 'content-with-two-cards__bg',
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '100vw',
        ]) !!}
    @endif

    <div class="site-container flex flex-col gap-55">
        @if ($title || $content)
            <div class="content-with-two-cards__copy" data-fade-up>
                @if ($title)
                    <h2 class="section-title content-with-two-cards__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                @endif
                @if ($content)
                    <p class="content-with-two-cards__text">{!! wp_kses($content, $rich) !!}</p>
                @endif
            </div>
        @endif

        @if ($cards)
            <ul class="content-with-two-cards__list" data-fade-up>
                @foreach ($cards as $card)
                    <li class="content-with-two-cards__item">
                        <article class="card content-with-two-cards__card">
                            @if ($card['imageId'])
                                {!! wp_get_attachment_image((int) $card['imageId'], 'large', false, [
                                    'class' => 'content-with-two-cards__img',
                                    // Decorative: the card title right below says what it is.
                                    'alt' => '',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                    'sizes' => '(min-width: 993px) 610px, 100vw',
                                ]) !!}
                            @endif
                            <div class="content-with-two-cards__body">
                                @if ($card['title'])
                                    <h3 class="h4 content-with-two-cards__card-title">{!! wp_kses($card['title'], $inline) !!}</h3>
                                @endif
                                @if ($card['content'])
                                    <p>{!! wp_kses($card['content'], $rich) !!}</p>
                                @endif
                            </div>
                            @if ($card['buttonText'] && $card['buttonUrl'])
                                <a class="btn btn-primary" href="{{ $card['buttonUrl'] }}">
                                    {{ wp_strip_all_tags($card['buttonText']) }}
                                    @if ($card['title'])
                                        <span class="sr-only">{{ sprintf(__('about %s', 'radicle'), wp_strip_all_tags($card['title'])) }}</span>
                                    @endif
                                </a>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
