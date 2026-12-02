{{--
  One FAQ accordion (radicle/faq-item) inside radicle/faq-accordions.
  $answer is the saved inner-block HTML (paragraphs, lists, columns, images).
--}}
@php($inline = ['br' => [], 'em' => [], 'strong' => []])

<div class="faq-accordions__item {{ $open ? 'is-open' : '' }}" data-accordion-item>
    <h3 class="faq-accordions__heading">
        <button type="button" class="faq-accordions__toggle" id="{{ $uid }}-toggle" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $uid }}" data-accordion-toggle>
            @if ($checkIcon)
                <x-icon-check class="faq-accordions__check" />
            @endif
            <span class="faq-accordions__question">{!! wp_kses($question, $inline) !!}</span>
            <x-icon-caret class="faq-accordions__caret" />
        </button>
    </h3>
    {{-- The panel is what opens and closes (accordion.js slides its height); the answer keeps the padding. --}}
    <div class="faq-accordions__panel" id="{{ $uid }}" role="region" aria-labelledby="{{ $uid }}-toggle" @unless ($open) hidden @endunless>
        <div class="faq-accordions__answer">
            {!! $answer !!}
        </div>
    </div>
</div>
