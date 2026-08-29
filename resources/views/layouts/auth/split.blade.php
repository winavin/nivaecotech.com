<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="auth-theme min-h-screen antialiased text-[#F7F5EE] relative overflow-x-hidden selection:bg-[#EE7532] selection:text-[#0A1614]">
        <div class="relative grid min-h-screen flex-col items-center justify-center lg:max-w-none lg:grid-cols-2 lg:px-0">
            <!-- Left Hero Brand Column (Desktop) -->
            <div class="relative hidden h-full flex-col justify-between p-12 text-[#F7F5EE] lg:flex border-r border-[#EE7532]/20 overflow-hidden bg-gradient-to-b from-[#0E2623] via-[#12312D] to-[#0A1614]">
                <!-- Panel grid & solar glow -->
                <div class="absolute inset-0 opacity-40 pointer-events-none panel-grid"></div>
                <div class="absolute top-10 left-10 w-96 h-96 bg-gradient-to-br from-[#F6A753]/20 to-transparent blur-[100px] pointer-events-none rounded-full"></div>

                <!-- Brand Logo Top -->
                <a href="{{ route('home') }}" class="relative z-20 flex items-center gap-3 group w-fit" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" class="h-11 w-auto transition-transform group-hover:scale-105 drop-shadow-md">
                    <div class="text-left flex flex-col">
                        <strong class="font-['Space_Grotesk'] text-lg font-bold tracking-wider text-[#F7F5EE] leading-tight group-hover:text-[#F6A753] transition-colors drop-shadow-sm">NIVA ECOTECH</strong>
                        <span class="font-['IBM_Plex_Mono'] text-[10px] text-[#F6A753] uppercase tracking-widest leading-tight font-semibold">Committed to ecological revolution</span>
                    </div>
                </a>

                <!-- Center Key Metric Highlights -->
                <div class="relative z-20 my-auto py-8 max-w-lg space-y-8">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#EE7532]/30 bg-[#EE7532]/10 text-xs font-['IBM_Plex_Mono'] text-[#F6A753] uppercase tracking-wider mb-4">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F6A753] animate-pulse"></span>
                            Solar EPC &amp; Clean Energy
                        </div>
                        <h2 class="font-['Space_Grotesk'] text-3xl xl:text-4xl font-bold leading-tight tracking-tight text-[#F7F5EE]">
                            Engineering Solar. <br><em class="not-italic bg-gradient-to-r from-[#F6A753] to-[#EE7532] bg-clip-text text-transparent">Sustaining Impact.</em>
                        </h2>
                        <p class="mt-3 text-sm text-[#F7F5EE]/75 leading-relaxed">
                            Empowering industries, institutions, and commercial developers across India with high-performance solar infrastructure.
                        </p>
                    </div>

                    <!-- Mini Stat Strip -->
                    <div class="grid grid-cols-3 gap-3 p-4 rounded-xl bg-[#0E2623]/80 border border-[#EE7532]/25 backdrop-blur-md">
                        <div class="text-center">
                            <div class="font-['IBM_Plex_Mono'] text-xl xl:text-2xl font-bold text-[#F6A753]">200<sup class="text-xs">+</sup></div>
                            <div class="text-[10px] text-[#F7F5EE]/70 uppercase tracking-wider mt-0.5">MW Delivered</div>
                        </div>
                        <div class="text-center border-x border-[#EE7532]/20">
                            <div class="font-['IBM_Plex_Mono'] text-xl xl:text-2xl font-bold text-[#F6A753]">09<sup class="text-xs">+</sup></div>
                            <div class="text-[10px] text-[#F7F5EE]/70 uppercase tracking-wider mt-0.5">Years Exp.</div>
                        </div>
                        <div class="text-center">
                            <div class="font-['IBM_Plex_Mono'] text-xl xl:text-2xl font-bold text-[#F6A753]">200<sup class="text-xs">+</sup></div>
                            <div class="text-[10px] text-[#F7F5EE]/70 uppercase tracking-wider mt-0.5">Clients</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Quote -->
                <div class="relative z-20 border-t border-[#EE7532]/20 pt-6">
                    <p class="font-['Space_Grotesk'] text-sm italic text-[#F7F5EE]/80">
                        &ldquo;Delivering sustainable excellence through innovative solar engineering.&rdquo;
                    </p>
                    <span class="block text-xs font-['IBM_Plex_Mono'] text-[#F6A753] mt-1">ISO 9001:2015 &bull; ISO 14001:2015 &bull; ISO 45001:2018 Certified</span>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="flex min-h-screen w-full flex-col justify-between p-6 sm:p-10 lg:p-12 relative bg-gradient-to-b from-[#0E2623] via-[#12312D] to-[#0A1614]">
                <div class="fixed inset-0 opacity-30 pointer-events-none panel-grid lg:hidden -z-10"></div>
                <div class="w-full max-w-md mx-auto my-auto flex flex-col gap-6">
                    <!-- Mobile Brand Logo -->
                    <a href="{{ route('home') }}" class="flex items-center gap-3 transition-transform hover:scale-[1.03] group lg:hidden justify-center mb-2" wire:navigate>
                        <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" class="h-10 w-auto drop-shadow-md">
                        <div class="text-left flex flex-col">
                            <strong class="font-['Space_Grotesk'] text-base font-bold tracking-wider text-[#F7F5EE] leading-tight">NIVA ECOTECH</strong>
                            <span class="font-['IBM_Plex_Mono'] text-[9.5px] text-[#F6A753] uppercase tracking-widest leading-tight font-semibold">Committed to ecological revolution</span>
                        </div>
                    </a>

                    <!-- Auth Form Card -->
                    <div class="auth-card relative w-full rounded-2xl p-6 sm:p-8 shadow-2xl">
                        {{ $slot }}
                    </div>

                    <!-- Return link -->
                    <div class="flex items-center justify-between text-xs text-[#F7F5EE]/75 px-2">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[#F7F5EE]/80 hover:text-[#F6A753] transition-colors font-medium" wire:navigate>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                            {{ __('Back to Homepage') }}
                        </a>
                        <span class="font-['IBM_Plex_Mono'] text-[11px] text-[#F7F5EE]/60">&copy; {{ date('Y') }} Niva Ecotech</span>
                    </div>
                </div>
            </div>
        </div>

        <x-toast />
    </body>
</html>


