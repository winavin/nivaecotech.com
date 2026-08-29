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
                            
                            <x-menu-item title="{{ __('Users') }}" icon="o-users" :link="route('users.index')" wire:navigate />
                            <x-menu-item title="{{ __('User Verifications') }}" icon="o-check-badge" :link="route('users.verifications')" wire:navigate />
                            <x-menu-item title="{{ __('Teams') }}" icon="o-user-group" :link="route('teams.index')" wire:navigate />
                            <x-menu-item title="{{ __('Projects') }}" icon="o-briefcase" :link="route('projects.index')" wire:navigate />
                            <x-menu-item title="{{ __('Blogs') }}" icon="o-document-text" :link="route('blogs.index')" wire:navigate />
                            <x-menu-item title="{{ __('Chat') }}" icon="o-chat-bubble-left-right" :link="route('chat.index')" wire:navigate />

                            <x-menu-sub title="{{ __('System Settings') }}" icon="o-cog-6-tooth">
                                <x-menu-item title="{{ __('Pipelines') }}" icon="o-adjustments-horizontal" :link="route('pipelines.index')" wire:navigate />
                                <x-menu-item title="{{ __('Products') }}" icon="o-cube" :link="route('products.index')" wire:navigate />
                                <x-menu-item title="{{ __('Departments') }}" icon="o-building-office-2" :link="route('departments.index')" wire:navigate />
                                <x-menu-item title="{{ __('Roles') }}" icon="o-shield-check" :link="route('roles.index')" wire:navigate />
                                <x-menu-item title="{{ __('Tree View') }}" icon="o-rectangle-group" :link="route('tree-view.index')" wire:navigate />
                            </x-menu-sub>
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

            <x-slot:content>
                {{ $slot }}
            </x-slot:content>
        </x-main>

        <x-app-dock />

        <x-toast />
    </body>
</html>
