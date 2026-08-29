@props([
    'title',
    'description' => null,
])

<div class="flex w-full flex-col text-center mb-6">
    <h1 class="font-['Space_Grotesk'] text-2xl font-bold tracking-tight text-[#F7F5EE]">{{ $title }}</h1>
    @if ($description)
        <p class="text-sm text-[#F7F5EE]/75 mt-1.5 font-['Inter']">{{ $description }}</p>
    @endif
</div>

