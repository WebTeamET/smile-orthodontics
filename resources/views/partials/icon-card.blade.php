{{--
  Icon card (shared by radicle/icon-with-three-card, four-icon-card-grid, retainer-instruction):
  100px Blue 3 tile with a white icon, optional title, text. $card = {iconId, title, content};
  $variant = 'snow' (on blue bands) | 'white' (on Snow bands).
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])
@php($rich = $inline + ['a' => ['href' => [], 'target' => [], 'rel' => []]])

<li class="icon-card icon-card--{{ $variant ?? 'snow' }}">
    @if ($card['iconId'])
        <span class="icon-card__icon">
            {{-- Decorative: the card text says what it means. --}}
            {!! wp_get_attachment_image((int) $card['iconId'], 'full', false, ['alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) !!}
        </span>
    @endif
    <div class="icon-card__body">
        @if ($card['title'])
            <h3 class="icon-card__title">{!! wp_kses($card['title'], $inline) !!}</h3>
        @endif
        @if ($card['content'])
            <p>{!! wp_kses($card['content'], $rich) !!}</p>
        @endif
    </div>
</li>
