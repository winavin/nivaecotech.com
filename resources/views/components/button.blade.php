@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'link' => null,
    'type' => 'button',
    'label' => null,
    'icon' => null,
    'iconRight' => null,
    'spinner' => null,
])

@if($label || $icon || $spinner)
    @php
        $btnLink = $link ?? $href;
    @endphp
    @if($btnLink)
        <a href="{!! $btnLink !!}" {{ $attributes->merge(['class' => 'btn']) }}>
            @if($icon)<span class="{{ $icon }}"></span>@endif
            @if($label)<span>{{ $label }}</span>@endif
            {{ $slot }}
            @if($iconRight)<span class="{{ $iconRight }}"></span>@endif
        </a>
    @else
        <button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn']) }}>
            @if($icon)<span class="{{ $icon }}"></span>@endif
            @if($label)<span>{{ $label }}</span>@endif
            {{ $slot }}
            @if($iconRight)<span class="{{ $iconRight }}"></span>@endif
        </button>
    @endif
@else
    <x-guest.button :variant="$variant" :size="$size" :href="$href ?? $link" :type="$type" {{ $attributes }}>
        {{ $slot }}
    </x-guest.button>
@endif
