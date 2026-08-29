@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-xs sm:text-sm px-4 py-2.5 rounded-xl bg-[#22c55e]/15 border border-[#22c55e]/30 text-[#86efac] text-center shadow-xs']) }}>
        {{ $status }}
    </div>
@endif

