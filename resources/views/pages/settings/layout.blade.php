<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <x-menu activate-by-route class="bg-base-200/50 dark:bg-zinc-800/50 rounded-box">
            <x-menu-item title="{{ __('Profile') }}" icon="o-user" :link="route('profile.edit')" wire:navigate />
            <x-menu-item title="{{ __('Security') }}" icon="o-shield-check" :link="route('security.edit')" wire:navigate />
            <x-menu-item title="{{ __('Appearance') }}" icon="o-swatch" :link="route('appearance.edit')" wire:navigate />
        </x-menu>
    </div>

    <div class="divider md:hidden"></div>

    <div class="flex-1 self-stretch max-md:pt-6">
        @if (isset($heading))
            <h2 class="text-lg font-semibold tracking-tight dark:text-white">{{ $heading }}</h2>
        @endif
        @if (isset($subheading))
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $subheading }}</p>
        @endif

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
