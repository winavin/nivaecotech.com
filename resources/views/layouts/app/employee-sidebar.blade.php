<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100 dark:bg-zinc-900 font-sans antialiased">
        <x-nav sticky full-width class="border-b border-base-200 dark:border-zinc-800 bg-base-100 dark:bg-zinc-900">
            <x-slot:brand>
                <label for="main-drawer" class="btn btn-ghost lg:hidden mr-2">
                    <x-icon name="o-bars-3" class="w-5 h-5" />
                </label>
                <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
            </x-slot:brand>
            <x-slot:actions>
                @auth
                    <x-desktop-user-menu />
                @endauth
            </x-slot:actions>
        </x-nav>

        <x-main sidebar-drawer-break="lg" full-width>
            <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-200/50 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800">
                <x-menu activate-by-route>
                    <x-menu-item title="{{ __('Dashboard') }}" icon="o-home" :link="route('dashboard')" wire:navigate />
                    <x-menu-item title="{{ __('Emails') }}" icon="o-envelope" :link="route('emails.index')" wire:navigate />
                    <x-menu-item title="{{ __('Client Businesses') }}" icon="o-building-office" :link="route('client-businesses.index')" wire:navigate />
                    <x-menu-item title="{{ __('Leads') }}" icon="o-funnel" :link="route('leads.index')" wire:navigate />
                    <x-menu-item title="{{ __('Chat') }}" icon="o-chat-bubble-left-right" :link="route('chat.index')" wire:navigate />
                </x-menu>
            </x-slot:sidebar>

            <x-slot:content>
                {{ $slot }}
            </x-slot:content>
        </x-main>

        <x-toast />
    </body>
</html>
