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
                    
                    <x-menu-item title="{{ __('Client Businesses') }}" icon="o-building-office" :link="route('client-businesses.index')" wire:navigate />
                    <x-menu-item title="{{ __('Leads') }}" icon="o-funnel" :link="route('leads.index')" wire:navigate />

                    @if(auth()->user()?->isSuperAdmin())
                        <x-menu-item title="{{ __('Users') }}" icon="o-users" :link="route('users.index')" wire:navigate />
                        <x-menu-item title="{{ __('Teams') }}" icon="o-user-group" :link="route('teams.index')" wire:navigate />
                    @endif
                    <x-menu-item title="{{ __('Projects') }}" icon="o-briefcase" :link="route('projects.index')" wire:navigate />
                    <x-menu-item title="{{ __('Emails') }}" icon="o-envelope" :link="route('emails.index')" wire:navigate />
                    @if(auth()->user()?->isSuperAdmin())
                        <x-menu-sub title="{{ __('Settings') }}" icon="o-cog-6-tooth">
                            <x-menu-item title="{{ __('Pipelines') }}" icon="o-adjustments-horizontal" :link="route('pipelines.index')" wire:navigate />
                            <x-menu-item title="{{ __('Products') }}" icon="o-cube" :link="route('products.index')" wire:navigate />
                            <x-menu-item title="{{ __('Departments') }}" icon="o-building-office-2" :link="route('departments.index')" wire:navigate />
                            <x-menu-item title="{{ __('Roles') }}" icon="o-shield-check" :link="route('roles.index')" wire:navigate />
                            <x-menu-item title="{{ __('Tree View') }}" icon="o-rectangle-group" :link="route('tree-view.index')" wire:navigate />
                        </x-menu-sub>
                    @endif
                </x-menu>
            </x-slot:sidebar>

            <x-slot:content>
                {{ $slot }}
            </x-slot:content>
        </x-main>

        <x-toast />
    </body>
</html>
