<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="auth-theme min-h-screen antialiased text-[#F7F5EE] relative overflow-x-hidden flex flex-col justify-between selection:bg-[#EE7532] selection:text-[#0A1614]">
        <!-- Panel grid background -->
        <div class="fixed inset-0 opacity-40 pointer-events-none panel-grid -z-10"></div>
        <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[750px] h-[380px] bg-gradient-to-b from-[#F6A753]/20 to-transparent blur-[120px] pointer-events-none -z-10 rounded-full"></div>

        <div class="flex min-h-svh flex-col items-center justify-center p-4 sm:p-6 md:p-10">
            <div class="flex w-full max-w-2xl flex-col gap-6 items-center">
                <!-- Brand Logo & Header -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 transition-transform hover:scale-[1.03] group mb-1" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" class="h-11 w-auto transition-transform group-hover:scale-105 drop-shadow-md">
                    <div class="text-left flex flex-col">
                        <strong class="font-['Space_Grotesk'] text-lg font-bold tracking-wider text-[#F7F5EE] leading-tight group-hover:text-[#F6A753] transition-colors drop-shadow-sm">NIVA ECOTECH</strong>
                        <span class="font-['IBM_Plex_Mono'] text-[10px] text-[#F6A753] uppercase tracking-widest leading-tight font-semibold">Committed to ecological revolution</span>
                    </div>
                </a>

                <!-- Card container -->
                <div class="auth-card relative w-full rounded-2xl p-6 sm:p-10 shadow-2xl">
                    {{ $slot }}
                </div>

                <!-- Footer info & link back to home -->
                <div class="flex items-center justify-between w-full text-xs text-[#F7F5EE]/75 px-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[#F7F5EE]/80 hover:text-[#F6A753] transition-colors font-medium" wire:navigate>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        {{ __('Back to Homepage') }}
                    </a>
                    <span class="font-['IBM_Plex_Mono'] text-[11px] text-[#F7F5EE]/60">&copy; {{ date('Y') }} Niva Ecotech</span>
                </div>
            </div>
        </div>

        <x-toast />
    </body>
</html>


