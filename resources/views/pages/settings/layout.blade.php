<div class="w-full space-y-6">
    <!-- Responsive Tabs Bar -->
    <div class="border-b border-base-200 dark:border-zinc-800">
        <nav class="flex space-x-2 md:space-x-4 overflow-x-auto pb-2 scrollbar-none" aria-label="Settings Tabs">
            <a href="{{ route('profile.edit') }}" wire:navigate 
               class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg transition-all whitespace-nowrap {{ request()->routeIs('profile.edit') ? 'bg-primary text-primary-content shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-base-200/60 dark:hover:bg-zinc-800/60' }}">
                <x-icon name="o-user" class="w-4 h-4" />
                <span>{{ __('Profile') }}</span>
            </a>

            <a href="{{ route('verification.edit') }}" wire:navigate 
               class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg transition-all whitespace-nowrap {{ request()->routeIs('verification.edit') ? 'bg-primary text-primary-content shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-base-200/60 dark:hover:bg-zinc-800/60' }}">
                <x-icon name="o-check-badge" class="w-4 h-4" />
                <span>{{ __('Verification & Details') }}</span>
            </a>

            <a href="{{ route('security.edit') }}" wire:navigate 
               class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg transition-all whitespace-nowrap {{ request()->routeIs('security.edit') ? 'bg-primary text-primary-content shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-base-200/60 dark:hover:bg-zinc-800/60' }}">
                <x-icon name="o-shield-check" class="w-4 h-4" />
                <span>{{ __('Security') }}</span>
            </a>

            <a href="{{ route('appearance.edit') }}" wire:navigate 
               class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg transition-all whitespace-nowrap {{ request()->routeIs('appearance.edit') ? 'bg-primary text-primary-content shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-base-200/60 dark:hover:bg-zinc-800/60' }}">
                <x-icon name="o-swatch" class="w-4 h-4" />
                <span>{{ __('Appearance') }}</span>
            </a>
        </nav>
    </div>

    <!-- Main Settings Content (Full Width) -->
    <div class="w-full">
        @if (isset($heading) || isset($subheading))
            <div class="mb-6">
                @if (isset($heading))
                    <h2 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">{{ $heading }}</h2>
                @endif
                @if (isset($subheading))
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $subheading }}</p>
                @endif
            </div>
        @endif

        <div class="w-full">
            {{ $slot }}
        </div>
    </div>
</div>
