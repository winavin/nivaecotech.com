<div {{ $attributes }}>
    <x-dropdown>
        <x-slot:trigger>
            <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 cursor-pointer" data-test="sidebar-menu-button">
                <x-avatar :image="auth()->user()->avatar_url" class="!w-8 !h-8 rounded-full object-cover" />
                <div class="flex-1 min-w-0 text-left">
                    <div class="font-medium text-sm truncate dark:text-white">{{ auth()->user()->name }}</div>
                </div>
                <x-icon name="o-chevron-up-down" class="w-4 h-4 text-gray-400" />
            </div>
        </x-slot:trigger>

        <div class="p-2 border-b border-base-200 dark:border-zinc-800 flex items-center gap-3">
            <x-avatar :image="auth()->user()->avatar_url" class="!w-10 !h-10 rounded-full object-cover" />
            <div class="flex-1 min-w-0">
                <div class="font-medium text-sm dark:text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
            </div>
        </div>

        <x-menu-item title="{{ __('Settings') }}" icon="o-cog-6-tooth" :link="route('profile.edit')" wire:navigate />
        <x-menu-separator />
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <x-menu-item title="{{ __('Log out') }}" icon="o-arrow-right-start-on-rectangle" onclick="event.preventDefault(); this.closest('form').submit();" class="text-error cursor-pointer" data-test="logout-button" />
        </form>
    </x-dropdown>
</div>
