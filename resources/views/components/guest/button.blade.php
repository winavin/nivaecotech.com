@props([
    'variant' => 'primary', // 'primary' | 'secondary' | 'outline' | 'ghost'
    'size' => 'md',        // 'sm' | 'md' | 'lg' | 'xl'
    'href' => null,
    'link' => null,
    'type' => 'button',
])

@php
    $url = $href ?? $link;
    $tag = $url ? 'a' : 'button';

    $isSecondary = in_array($variant, ['secondary', 'outline', 'ghost']);
    $variantClass = $isSecondary ? 'niva-btn--secondary' : 'niva-btn--primary';

    $sizeClass = match ($size) {
        'sm' => 'niva-btn--sm',
        'lg' => 'niva-btn--lg',
        'xl' => 'niva-btn--xl',
        default => 'niva-btn--md',
    };

    $classes = "niva-btn {$variantClass} {$sizeClass}";
@endphp

@if($tag === 'a')
    <a href="{{ $url }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
