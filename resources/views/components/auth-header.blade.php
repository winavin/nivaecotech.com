@props([
    'title',
    'description' => null,
])

<div class="flex w-full flex-col text-center mb-6">
    <h1 class="text-xl font-semibold tracking-tight dark:text-white">{{ $title }}</h1>
    @if ($description)
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $description }}</p>
    @endif
</div>
