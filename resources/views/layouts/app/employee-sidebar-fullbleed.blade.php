<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100 dark:bg-zinc-900 font-sans antialiased pb-20 lg:pb-0">
        <x-main sidebar-drawer-break="lg" full-width>
            <x-slot:sidebar drawer="main-drawer" class="bg-base-200/50 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800">
                <div class="flex flex-col justify-between h-full min-h-screen">
                    <div>
                        <div class="p-4 border-b border-base-200 dark:border-zinc-800">
                            <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
                        </div>
                        <x-sidebar-user-header />

                        <x-menu :title="null" activate-by-route>
                            <x-menu-item title="{{ __('Dashboard') }}" icon="o-home" :link="route('dashboard')" wire:navigate />
                            <x-menu-item title="{{ __('Emails') }}" icon="o-envelope" :link="route('emails.index')" wire:navigate />
                            <x-menu-item title="{{ __('Client Businesses') }}" icon="o-building-office" :link="route('client-businesses.index')" wire:navigate />
                            <x-menu-item title="{{ __('Leads') }}" icon="o-funnel" :link="route('leads.index')" wire:navigate />
                            <x-menu-item title="{{ __('Chat') }}" icon="o-chat-bubble-left-right" :link="route('chat.index')" wire:navigate />
                        </x-menu>
                    </div>

                    <div class="p-3 border-t border-base-200 dark:border-zinc-800 space-y-3 bg-base-100/50 dark:bg-zinc-900/50">
                        <livewire:team-selector />
                        <x-menu :title="null" class="p-0">
                            <x-menu-item title="{{ __('User Settings') }}" icon="o-user" :link="route('profile.edit')" wire:navigate />
                        </x-menu>
                    </div>
                </div>
            </x-slot:sidebar>

            {{-- No padding, full height minus dock on mobile for full-bleed pages like chat --}}
            <x-slot:content class="!p-0 h-[calc(100vh-5rem)] lg:h-screen overflow-hidden">
                {{ $slot }}
            </x-slot:content>
        </x-main>

        <x-app-dock />

        <x-toast />
    </body>
</html>
