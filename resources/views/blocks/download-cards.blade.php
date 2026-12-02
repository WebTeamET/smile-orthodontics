{{--
  Download cards (radicle/download-cards). Figma: New Patient Forms "Section 1" (2:25882).
  Editor: resources/js/editor/download-cards.block.jsx.
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($headingId = wp_unique_id('download-cards-title-'))
{{-- Decorative file icon, the same on every card (the card's name says what the file is). --}}
@php($icon = $iconId ? wp_get_attachment_image($iconId, 'full', false, ['class' => 'download-cards__file-icon', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) : '')

<section class="download-cards section-y {{ $className }}" @if ($title) aria-labelledby="{{ $headingId }}" @endif>
    <div class="site-container">
        <div class="download-cards__inner">
            @if ($title || $content)
                <div class="download-cards__copy" data-fade-up>
                    @if ($title)
                        <h2 class="section-title download-cards__title" id="{{ $headingId }}">{!! wp_kses($title, $inline) !!}</h2>
                    @endif
                    @if ($content)
                        <p>{!! wp_kses($content, $rich) !!}</p>
                    @endif
                </div>
            @endif

            @if ($items)
                <ul class="download-cards__list" data-fade-up @if ($textureUrl) style="--card-texture: url('{{ esc_url($textureUrl) }}')" @endif>
                    @foreach ($items as $item)
                        <li>
                            @if ($item['href'])
                                <a class="download-cards__card" href="{{ $item['href'] }}" @if ($item['download']) download @else target="_blank" rel="noopener" @endif>
                            @else
                                <div class="download-cards__card">
                            @endif
                                <span class="download-cards__icons" aria-hidden="true">
                                    {!! $icon !!}
                                    {{-- On every card, as in Figma (a card without a file or link isn't clickable). --}}
                                    <x-icon-download class="download-cards__download" />
                                </span>
                                {{-- " - " as an entity: WordPress would turn it into an en dash ("Medical History – Adult"); Figma has a hyphen. --}}
                                <span class="download-cards__name">{!! str_replace(' - ', ' &#45; ', wp_kses($item['title'], $inline)) !!}</span>
                                @if ($item['href'])
                                    <span class="sr-only">{{ $item['download'] ? __('(download)', 'radicle') : __('(opens in a new tab)', 'radicle') }}</span>
                                @endif
                            @if ($item['href'])
                                </a>
                            @else
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
