@props([
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'h-14',
        'lg' => 'h-28',
        default => 'h-20',
    };
@endphp

<img
    src="{{ asset('images/logo.png') }}"
    alt="Akevas"
    {{ $attributes->merge(['class' => "{$sizeClass} -my-3 w-auto object-contain select-none"]) }}
>
