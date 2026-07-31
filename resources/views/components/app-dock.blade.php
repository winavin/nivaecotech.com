<div class="dock lg:hidden border-t border-base-200 dark:border-zinc-800 bg-base-100 dark:bg-zinc-900 z-40">
    <label for="main-drawer" class="cursor-pointer">
        <x-icon name="o-bars-3" class="w-6 h-6" />
        <span class="dock-label">{{ __('Menu') }}</span>
    </label>

    <a href="{{ route('chat.index') }}" wire:navigate class="{{ request()->routeIs('chat.*') ? 'dock-active' : '' }}">
        <x-icon name="o-chat-bubble-left-right" class="w-6 h-6" />
        <span class="dock-label">{{ __('Chat') }}</span>
    </a>

    <a href="{{ route('emails.index') }}" wire:navigate class="{{ request()->routeIs('emails.*') ? 'dock-active' : '' }}">
        <x-icon name="o-envelope" class="w-6 h-6" />
        <span class="dock-label">{{ __('Email') }}</span>
    </a>

    <button type="button" class="cursor-pointer">
        <x-icon name="o-sparkles" class="w-6 h-6" />
        <span class="dock-label">{{ __('App') }}</span>
    </button>
</div>
