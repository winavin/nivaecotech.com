<!-- Full Width Header Navigation -->
<div class="fixed top-0 left-0 w-full z-50 border-b transition-all duration-300"
    :class="{ 'bg-white/95 shadow-lg border-gray-100': scrolled, 'bg-slate-900 border-slate-800': !scrolled }"
    x-data="{ mobileMenuOpen: false }">
    <nav class="container mx-auto max-w-7xl flex items-center justify-between px-4 py-3">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/Logo.svg') }}" alt="Logo"
                class="h-8 md:h-10 w-auto transition-transform group-hover:scale-110">
            <div class="flex flex-col">
                <span
                    class="font-black text-sm md:text-lg uppercase tracking-wide leading-none transition-colors duration-300"
                    :class="scrolled ? 'text-slate-800' : 'text-white'">Niva
                    Ecotech</span>
                <span class="text-[9px] md:text-[11px] font-medium tracking-wide transition-colors duration-300"
                    :class="scrolled ? 'text-slate-600' : 'text-white/80'">Committed to
                    ecological revolution</span>
            </div>
        </a>

        <!-- Desktop Links -->
        <div class="hidden md:flex items-center gap-8">
            <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                @mouseleave="open = false">
                <button
                    class="flex items-center gap-1 text-sm font-bold transition-colors uppercase tracking-wider focus:outline-none py-4"
                    :class="scrolled ? 'text-slate-600 group-hover:text-green-600' : 'text-white group-hover:text-green-400'">
                    Services
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                        :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    class="absolute top-full -left-2 mt-2 w-64 bg-white rounded-xl shadow-2xl border border-slate-100 overflow-hidden py-3 z-50 ring-1 ring-black/5"
                    style="display: none;">

                    <a href="{{ route('guest.services.solar-park-development') }}"
                        class="block px-6 py-3 text-[15px] font-medium text-slate-700 hover:text-green-600 hover:bg-slate-50 transition-colors">
                        Solar Park Development
                    </a>
                    <a href="{{ route('guest.services.rooftop-solar-epc') }}"
                        class="block px-6 py-3 text-[15px] font-medium text-slate-700 hover:text-green-600 hover:bg-slate-50 transition-colors">
                        Rooftop Solar EPC
                    </a>
                    <a href="{{ route('guest.services.operations-maintenance') }}"
                        class="block px-6 py-3 text-[15px] font-medium text-slate-700 hover:text-green-600 hover:bg-slate-50 transition-colors">
                        Operations and Maintenance
                    </a>
                    <a href="{{ route('guest.services.fund-raising') }}"
                        class="block px-6 py-3 text-[15px] font-medium text-slate-700 hover:text-green-600 hover:bg-slate-50 transition-colors">
                        Fund Raising
                    </a>
                    <a href="{{ route('guest.services.project-consulting') }}"
                        class="block px-6 py-3 text-[15px] font-medium text-slate-700 hover:text-green-600 hover:bg-slate-50 transition-colors">
                        Project Consulting
                    </a>
                </div>
            </div>
            <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                @mouseleave="open = false">
                <button
                    class="flex items-center gap-1 text-sm font-bold transition-colors uppercase tracking-wider focus:outline-none py-4"
                    :class="scrolled ? 'text-slate-600 group-hover:text-green-600' : 'text-white group-hover:text-green-400'">
                    Portfolio
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                        :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <!-- Mega Menu Dropdown -->
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    class="absolute top-full -left-20 w-[600px] bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden p-6 z-50 ring-1 ring-black/5"
                    style="display: none;">

                    <div class="grid grid-cols-2 gap-6">
                        <!-- Solar Parks Card -->
                        <a href="{{ route('guest.portfolio.solar-parks') }}"
                            class="flex gap-4 group/card p-2 rounded-xl hover:bg-slate-50 transition-colors">
                            <div class="w-24 h-24 shrink-0 overflow-hidden rounded-lg">
                                <img src="{{ asset('images/solar_park_banner.png') }}" alt="Solar Parks"
                                    class="w-full h-full object-cover group-hover/card:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4
                                    class="font-bold text-slate-800 text-lg mb-1 group-hover/card:text-green-600 transition-colors">
                                    Solar Parks</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Transforming sunlight into
                                    sustainable power.</p>
                            </div>
                        </a>

                        <!-- Rooftop Card -->
                        <a href="{{ route('guest.portfolio.rooftop') }}"
                            class="flex gap-4 group/card p-2 rounded-xl hover:bg-slate-50 transition-colors">
                            <div class="w-24 h-24 shrink-0 overflow-hidden rounded-lg">
                                <img src="{{ asset('images/rooftop_solar_banner.png') }}" alt="Rooftop"
                                    class="w-full h-full object-cover group-hover/card:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4
                                    class="font-bold text-slate-800 text-lg mb-1 group-hover/card:text-green-600 transition-colors">
                                    Rooftop</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Converting sunlight into clean
                                    energy.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Side -->
        <div class="flex items-center gap-2">
            <a href="{{ route('guest.contact') }}"
                class="hidden md:inline-flex btn btn-sm rounded-full px-6 text-white font-bold shadow-md hover:shadow-green-500/50 border-none bg-green-600 hover:bg-green-700 transition-all">Contact
                Us</a>

            <!-- Mobile Menu Trigger -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                class="btn btn-sm btn-square btn-ghost md:hidden transition-colors duration-300"
                :class="scrolled ? 'text-slate-800' : 'text-white'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu Sheet -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="absolute top-full left-0 w-full border-b border-white/20 shadow-xl bg-white/95 backdrop-blur-xl p-4 flex flex-col gap-2 md:hidden overflow-hidden"
        style="display: none;">

        <div x-data="{ servicesOpen: false }">
            <button @click="servicesOpen = !servicesOpen"
                class="btn btn-ghost justify-between w-full text-left font-bold text-slate-700">
                Services
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                    :class="{ 'rotate-180': servicesOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="servicesOpen" class="pl-4 flex flex-col gap-1 bg-slate-50/50 rounded-lg pb-2">
                <a href="{{ route('guest.services.solar-park-development') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Solar
                    Park Development</a>
                <a href="{{ route('guest.services.rooftop-solar-epc') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Rooftop
                    Solar EPC</a>
                <a href="{{ route('guest.services.operations-maintenance') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Operations
                    & Maintenance</a>
                <a href="{{ route('guest.services.fund-raising') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Fund
                    Raising</a>
                <a href="{{ route('guest.services.project-consulting') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Project
                    Consulting</a>
            </div>
        </div>
        
        <div x-data="{ portfolioOpen: false }">
            <button @click="portfolioOpen = !portfolioOpen"
                class="btn btn-ghost justify-between w-full text-left font-bold text-slate-700">
                Portfolio
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                    :class="{ 'rotate-180': portfolioOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="portfolioOpen" class="pl-4 flex flex-col gap-1 bg-slate-50/50 rounded-lg pb-2">
                <a href="{{ route('guest.portfolio.solar-parks') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Solar Parks</a>
                <a href="{{ route('guest.portfolio.rooftop') }}"
                    class="btn btn-ghost btn-sm justify-start font-medium text-slate-600 hover:text-green-600 h-auto py-2 text-wrap text-left">Rooftop</a>
            </div>
        </div>

        <div class="divider my-1"></div>
        <a href="{{ route('guest.contact') }}"
            class="btn rounded-full text-white font-bold shadow-lg border-none bg-gradient-to-r from-green-600 to-green-500 w-full">Contact
            Us</a>
    </div>
</div>
