{{--
  Bulleted (or numbered) list from a block's `listItems` attribute (array of inline-HTML strings).
  Usage: @include('partials.bullet-list', ['items' => $listItems, 'class' => 'extra-class'])
  'ordered' => true renders an <ol class="number-list"> ("1." "2." … in Blue 3).
--}}
@php($rich = ['br' => [], 'em' => [], 'strong' => [], 'a' => ['href' => [], 'target' => [], 'rel' => []]])
@php($tag = ! empty($ordered) ? 'ol' : 'ul')

@if (! empty($items))
    <{{ $tag }} class="{{ $tag === 'ol' ? 'number-list' : 'bullet-list' }} {{ $class ?? '' }}">
        @foreach ($items as $item)
            <li>{!! wp_kses($item, $rich) !!}</li>
        @endforeach
    </{{ $tag }}>
@endif
