@extends('layouts.guest')

@section('title', 'Solar Parks Portfolio - Niva Ecotech')
@section('description', 'Discover our high-performance utility scale solar parks located across India.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/solar_park_portfolio_banner.png') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
@endpush

@section('content')
    <!-- Page Hero Section -->
    <section id="hero-section" class="relative min-h-[60vh] w-full flex items-center justify-center">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-slate-900/40"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto" data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                Solar <span class="text-green-400">Parks</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-3xl mx-auto">
                Your Partner in Developing High-Performance Solar Parks.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-green-600 font-bold uppercase tracking-widest text-sm mb-2">WE ARE PROUD OF OUR</h3>
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900">
                    Open Access Utility Scale <span class="gradient-text">Solar Parks</span>
                </h2>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <!-- Menon Pistons -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/menon-pistons.jpg') }}" alt="Menon Pistons"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">MENON PISTONS</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            SHIROLI MIDC
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">4.00 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Sanstar -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="50">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/sanstar.jpg') }}" alt="Sanstar"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">SANSTAR</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            SHIRPUR
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">3.50 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Menon Pistons and Rings -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/menon-pistons-and-rings.jpg') }}" alt="Menon Pistons and Rings"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">MENON PISTONS AND RINGS</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            TOAP SAMBHAPUR
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">3.00 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Veeresha Techno Industries -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="150">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/veeresha-techno-industries-private-limited.jpg') }}"
                            alt="Veeresha Techno Industries"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">VEERESHA TECHNO</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            KUPWAD
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">3.00 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Castco -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/castco.jpg') }}" alt="Castco"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">CASTCO</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            TOAP SAMBHAPUR
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">2.80 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Kasturi Foundry -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="250">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/kasturi-foundry.jpg') }}" alt="Kasturi Foundry"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">KASTURI FOUNDRY</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            KAGAL
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">2.80 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Western Coal India -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/western-coal-india.jpg') }}" alt="Western Coal India"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">WESTERN COAL INDIA</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            CHHINDWADA
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">21.00 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Precision Camshaft -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="350">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/precision-camshaft-limited.jpg') }}" alt="Precision Camshaft"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">PRECISION CAMSHAFT</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            SOLAPUR
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">15.00 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- Mayura Steels -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/mayura-steels-private-limited.jpg') }}" alt="Mayura Steels"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">MAYURA STEELS</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            SHIROLI MIDC
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">1.50 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

                <!-- KIE Engineering -->
                <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="450">
                    <div
                        class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                        <img src="{{ asset('images/esteemed-clients/kie-engineering.jpg') }}" alt="KIE Engineering"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg">KIE ENGINEERING</h3>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            SOLAPUR
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Capacity</span>
                            <span class="text-xl font-black text-green-600">1.50 <span
                                    class="text-xs text-green-600/70 font-bold">MWh</span></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
