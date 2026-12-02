@props([
    'type' => null,
    'message' => null,
])

@php($class = match ($type) {
    'success' => 'bg-snow',
    'caution' => 'bg-snow',
    'warning' => 'bg-snow',
    default => 'bg-snow',
})

<div {{ $attributes->merge(['class' => "px-8 py-4 {$class}"]) }}>
    {!! $message ?? $slot !!}
</div>
