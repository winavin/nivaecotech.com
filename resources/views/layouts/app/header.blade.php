<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100 dark:bg-zinc-900 font-sans antialiased">
        <x-nav sticky class="border-b border-base-200 dark:border-zinc-800">
            <x-slot:brand>
                <label for="header-drawer" class="btn btn-ghost lg:hidden mr-2">
                    <x-icon name="o-bars-3" class="w-5 h-5" />
                </label>
                <div class="hidden lg:block">
                    <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
                </div>
            </x-slot:brand>
            <x-slot:actions>
                @auth
                    <x-desktop-user-menu />
                @endauth
            </x-slot:actions>
        </x-nav>

        <x-main sidebar-drawer-break="lg">
            <x-slot:sidebar drawer="header-drawer" collapsible class="bg-base-200/50 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800">
                <div class="px-4 py-3 border-b border-base-200 dark:border-zinc-800">
                    <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                </div>
                <x-menu activate-by-route>
                    <x-menu-item title="{{ __('Dashboard') }}" icon="o-squares-2x2" :link="route('dashboard')" wire:navigate />
                </x-menu>
            </x-slot:sidebar>

            <x-slot:content>
                {{ $slot }}
            </x-slot:content>
        </x-main>

        <x-toast />
    </body>
</html>
