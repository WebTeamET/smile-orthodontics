{{--
  smile button (Figma: pill, Open Sans Bold 16/24, uppercase, 28 × 10 padding).
  Styles live in resources/css/component.css (.btn, .btn-primary, .btn-light).

  variant: primary (Blue 1, default) | light (white, for blue/photo backgrounds) | outline
--}}
@php
    $element = $attributes->get('element', 'a');
    if ($element === 'a' && ! $attributes->has('href')) {
        $element = 'button';
    }

    $variants = [
        'primary' => 'btn-primary',
        'light' => 'btn-light',
        'outline' => 'border-2 border-blue-1 bg-transparent text-blue-1 hover:bg-blue-1 hover:text-white',
    ];
    $variant = $variants[$attributes->get('variant', 'primary')] ?? $variants['primary'];
@endphp

<{{ $element }}
    class="btn {{ $variant }} {{ $attributes->get('class') }}"

    @foreach ($attributes->except(['class', 'variant', 'element']) as $key => $value)
        {{ $key }}="{{ $value }}"
    @endforeach
>
    {{ $slot }}
</{{ $element }}>
