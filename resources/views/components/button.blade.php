@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center gap-2 px-6 py-3 rounded-full font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';
    
    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary/90 focus:ring-primary',
        'secondary' => 'bg-secondary text-primary hover:bg-secondary/90 focus:ring-secondary',
        'outline' => 'border-2 border-primary text-primary hover:bg-primary hover:text-white focus:ring-primary',
        'ghost' => 'text-tertiary hover:bg-neutral hover:text-primary focus:ring-neutral',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
