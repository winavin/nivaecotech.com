<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-base-100 dark:bg-zinc-900 font-sans antialiased pb-20 lg:pb-0">
        <x-main sidebar-drawer-break="lg" full-width>
            <x-slot:sidebar drawer="main-drawer" class="bg-base-200/50 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800">
                <div class="flex flex-col justify-between h-full min-h-screen">
                    @php
                        $user = auth()->user();
                        $currentRole = $user?->currentRole();
                    @endphp
                    <div>
                        <div class="p-4 border-b border-base-200 dark:border-zinc-800">
                            <x-app-logo href="{{ route('dashboard') }}" wire:navigate />
                        </div>
                        <x-sidebar-user-header />

                        <livewire:role-selector />

                        <x-menu :title="null" activate-by-route>
                            <x-menu-item title="{{ __('Dashboard') }}" icon="o-home" :link="route('dashboard')" wire:navigate />

                            @if(\App\Support\RoleNavigation::canAccess('client-businesses', $currentRole, $user))
                                <x-menu-item title="{{ __('Client Businesses') }}" icon="o-building-office" :link="route('client-businesses.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('leads', $currentRole, $user))
                                <x-menu-item title="{{ __('Leads') }}" icon="o-funnel" :link="route('leads.index')" wire:navigate />
                            @endif
                            
                            @if(\App\Support\RoleNavigation::canAccess('users', $currentRole, $user))
                                <x-menu-item title="{{ __('Users') }}" icon="o-users" :link="route('users.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('user-roles', $currentRole, $user))
                                <x-menu-item title="{{ __('User Roles') }}" icon="o-user-group" :link="route('user-roles.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('users.verifications', $currentRole, $user))
                                <x-menu-item title="{{ __('User Verifications') }}" icon="o-check-badge" :link="route('users.verifications')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('teams', $currentRole, $user))
                                <x-menu-item title="{{ __('Teams') }}" icon="o-user-group" :link="route('teams.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('projects', $currentRole, $user))
                                <x-menu-item title="{{ __('Projects') }}" icon="o-briefcase" :link="route('super-admin.projects.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('blogs', $currentRole, $user))
                                <x-menu-item title="{{ __('Blogs') }}" icon="o-document-text" :link="route('blogs.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('testimonials', $currentRole, $user))
                                <x-menu-item title="{{ __('Testimonials') }}" icon="o-chat-bubble-bottom-center-text" :link="route('testimonials.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::canAccess('chat', $currentRole, $user))
                                <x-menu-item title="{{ __('Chat') }}" icon="o-chat-bubble-left-right" :link="route('chat.index')" wire:navigate />
                            @endif

                            @if(\App\Support\RoleNavigation::hasAnySettingsAccess($currentRole, $user))
                                <x-menu-sub title="{{ __('System Settings') }}" icon="o-cog-6-tooth">
                                    @if(\App\Support\RoleNavigation::canAccess('pipelines', $currentRole, $user))
                                        <x-menu-item title="{{ __('Pipelines') }}" icon="o-adjustments-horizontal" :link="route('pipelines.index')" wire:navigate />
                                    @endif

                                    @if(\App\Support\RoleNavigation::canAccess('products', $currentRole, $user))
                                        <x-menu-item title="{{ __('Products') }}" icon="o-cube" :link="route('products.index')" wire:navigate />
                                    @endif

                                    @if(\App\Support\RoleNavigation::canAccess('departments', $currentRole, $user))
                                        <x-menu-item title="{{ __('Departments') }}" icon="o-building-office-2" :link="route('departments.index')" wire:navigate />
                                    @endif

                                    @if(\App\Support\RoleNavigation::canAccess('roles', $currentRole, $user))
                                        <x-menu-item title="{{ __('Roles') }}" icon="o-shield-check" :link="route('roles.index')" wire:navigate />
                                    @endif

                                    @if(\App\Support\RoleNavigation::canAccess('tree-view', $currentRole, $user))
                                        <x-menu-item title="{{ __('Tree View') }}" icon="o-rectangle-group" :link="route('tree-view.index')" wire:navigate />
                                    @endif
                                </x-menu-sub>
                            @endif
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
