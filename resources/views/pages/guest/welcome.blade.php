@extends('layouts.guest')

@section('title', 'Niva Ecotech - Sustainable Excellence')
@section('description', 'Empowering Your Future with Sustainable Excellence - Utility Scale and Rooftop Solar Solutions')

@section('content')
    <!-- Premium Hero Section with Auto-Playing Animation -->
    <section id="hero-section" class="relative h-screen w-full bg-white" x-data="heroAnimation()" x-init="init()">
        <!-- Canvas Container -->
        <div class="relative h-full w-full overflow-hidden bg-white">
            <!-- Placeholder Image (First Frame) - Visible immediately -->
            <img src="{{ asset('sequence/ezgif-frame-001.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover z-0">

            <!-- Canvas -->
            <canvas x-ref="canvas" class="relative w-full h-full object-cover z-10"
                :class="{ 'opacity-0': !loaded, 'opacity-100 transition-opacity duration-300': loaded }"></canvas>

            <!-- Background Overlay (No Blur, Tint at End) -->
            <div class="absolute inset-0 transition-colors duration-2000 ease-linear z-20"
                :class="animationEnded ? 'bg-white/60' : 'bg-white/0'"></div>

            <!-- Text Overlay -->
            <div
                class="absolute inset-0 pointer-events-none flex items-center justify-center text-center px-4 md:px-6 z-30">
                <div class="relative" x-transition:enter="transition ease-out duration-1000 delay-500"
                    x-transition:enter-start="opacity-0 translate-y-10"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="relative p-6 md:p-10">
                        <h1
                            class="text-3xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-3 md:mb-4 tracking-tight leading-tight">
                            Engineering Solar. Sustaining Impact.</h1>
                        <p
                            class="text-base sm:text-lg md:text-2xl text-slate-900 mb-6 md:mb-8 max-w-3xl mx-auto font-bold px-2">
                            Reliable solutions across utility-scale and rooftop solar systems.</p>
                        <div
                            class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center pointer-events-auto items-center">
                            <a href="{{ route('guest.contact') }}"
                                class="btn w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white border-none rounded-full px-8 md:px-10 py-2 md:py-3 font-bold shadow-xl hover:shadow-2xl transition-all hover:scale-105 min-h-[44px] sm:min-h-[48px]">
                                Get Started
                            </a>
                            <a href="#about-section"
                                class="btn w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white border-none rounded-full px-8 md:px-10 py-2 md:py-3 font-bold shadow-xl transition-all hover:scale-105 min-h-[44px] sm:min-h-[48px]">
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-8 md:py-12 bg-gradient-to-br from-slate-50 via-green-50 to-blue-50 relative overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="blob w-96 h-96 bg-green-400 top-20 left-10"></div>
        <div class="blob w-96 h-96 bg-blue-400 bottom-20 right-10" style="animation-delay: 2s;"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12 md:mb-16 px-4" data-aos="fade-up">
                <div
                    class="inline-flex items-center gap-2 px-4 md:px-6 py-2 md:py-3 rounded-full bg-white/80 backdrop-blur-md shadow-lg border border-green-100 mb-4 md:mb-6">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="text-xs md:text-sm font-bold text-slate-700">Comprehensive Solar Solutions</span>
                </div>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Our Core <span
                        class="gradient-text">Solutions</span>
                </h2>
                <p class="text-slate-600 text-base md:text-lg max-w-2xl mx-auto px-4">Powering the future with
                    comprehensive solar
                    technologies and sustainable energy innovations.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div data-aos="fade-up" data-aos-delay="100"
                    class="card w-full bg-base-100 shadow-xl image-full card-hover-effect h-96 group rounded-3xl overflow-hidden">
                    <figure><img src="{{ asset('images/1-bhero.jpg') }}" alt="Utility Scale Parks"
                            class="group-hover:scale-110 transition-transform duration-700 w-full h-full object-cover" />
                    </figure>
                    <div class="card-body justify-end">
                        <div
                            class="feature-icon w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h2 class="card-title text-2xl mb-2 font-bold">Utility Scale Parks</h2>
                        <p class="grow-0 text-white/90">Large-scale solar energy installations generating electricity
                            from sunlight.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div data-aos="fade-up" data-aos-delay="200"
                    class="card w-full bg-base-100 shadow-xl image-full card-hover-effect h-96 group rounded-3xl overflow-hidden">
                    <figure><img src="{{ asset('images/2-bhero.jpeg') }}" alt="O&M Services"
                            class="group-hover:scale-110 transition-transform duration-700 w-full h-full object-cover" />
                    </figure>
                    <div class="card-body justify-end">
                        <div
                            class="feature-icon w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h2 class="card-title text-2xl mb-2 font-bold">O&M Services</h2>
                        <p class="grow-0 text-white/90">Regular monitoring and repair of solar installations.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div data-aos="fade-up" data-aos-delay="300"
                    class="card w-full bg-base-100 shadow-xl image-full card-hover-effect h-96 group rounded-3xl overflow-hidden">
                    <figure><img src="{{ asset('images/3-bhero.jpg') }}" alt="Rooftop Solar EPC"
                            class="group-hover:scale-110 transition-transform duration-700 w-full h-full object-cover" />
                    </figure>
                    <div class="card-body justify-end">
                        <div
                            class="feature-icon w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <h2 class="card-title text-2xl mb-2 font-bold">Rooftop Solar EPC</h2>
                        <p class="grow-0 text-white/90">Design and construction of rooftop solar installations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-8 md:py-12 bg-base-200 relative overflow-hidden">
        <div class="blob w-96 h-96 bg-green-300 top-40 right-20" style="animation-delay: 1s;"></div>
        <div class="blob w-96 h-96 bg-blue-300 bottom-40 left-20" style="animation-delay: 3s;"></div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-4xl mx-auto mb-12 md:mb-20 px-4" data-aos="fade-up">
                <div
                    class="inline-flex items-center gap-2 px-4 md:px-6 py-2 md:py-3 rounded-full bg-gradient-to-r from-green-600 to-green-500 text-white shadow-lg mb-4 md:mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-bold tracking-widest uppercase text-xs md:text-sm">Why Choose Niva Ecotech?</span>
                </div>
                <h2 class="text-2xl md:text-4xl lg:text-5xl font-extrabold mb-6 md:mb-8 leading-tight text-slate-900">
                    Financial gains,
                    convenience & <br class="hidden md:block" /> <span class="gradient-text">future-proof
                        investments</span>.</h2>
                <p class="text-base md:text-xl text-slate-600 leading-relaxed max-w-3xl mx-auto">At Niva Ecotech, we
                    stand out as
                    your ideal partner in harnessing the power of sustainable energy solutions.</p>
            </div>

            <!-- Features List -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">

                <!-- Item 1 (Green Card) - Left Column -->
                <div data-aos="fade-right" data-aos-delay="100"
                    class="relative bg-gradient-to-r from-green-600 to-green-500 rounded-3xl p-8 overflow-hidden shadow-2xl shadow-green-900/20 text-white flex flex-col md:flex-row items-center gap-8 group hover:-translate-y-2 hover:shadow-3xl transition-all duration-500 ease-out">
                    <div
                        class="text-[120px] md:text-[160px] font-black leading-none opacity-20 select-none shrink-0 font-sans tracking-tighter mix-blend-overlay">
                        1</div>
                    <div class="relative z-10 text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3">Expertise that Matters</h3>
                        <p class="text-base md:text-lg opacity-90 leading-relaxed font-medium">Our experienced team
                            brings a wealth of knowledge ensuring success from conception to completion.</p>
                    </div>
                </div>

                <!-- Item 2 (Grey Card) - Right Column -->
                <div data-aos="fade-left" data-aos-delay="100"
                    class="relative bg-slate-100 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 md:text-right group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="md:order-2 text-[120px] md:text-[160px] font-black leading-none text-slate-300 select-none shrink-0 font-sans tracking-tighter group-hover:text-green-200 transition-colors duration-500">
                        2</div>
                    <div class="md:order-1 relative z-10 text-center md:text-right">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3 text-slate-800">Comprehensive Solution</h3>
                        <p class="text-base md:text-lg text-slate-600 leading-relaxed">From project planning to
                            maintenance, we offer a full-suite service covering every facet of solar energy.</p>
                    </div>
                </div>

                <!-- Item 4 (Grey Card) - Left Column -->
                <div data-aos="fade-right" data-aos-delay="200"
                    class="relative bg-slate-100 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 md:text-left group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="md:order-1 text-[120px] md:text-[160px] font-black leading-none text-slate-300 select-none shrink-0 font-sans tracking-tighter group-hover:text-green-200 transition-colors duration-500">
                        4</div>
                    <div class="md:order-2 relative z-10 text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3 text-slate-800">Client-Centric Approach</h3>
                        <p class="text-base md:text-lg text-slate-600 leading-relaxed">Your needs are at the heart of
                            everything we do. We tailor our services to meet your unique requirements.</p>
                    </div>
                </div>

                <!-- Item 3 (Green Card) - Right Column -->
                <div data-aos="fade-left" data-aos-delay="200"
                    class="relative bg-gradient-to-r from-green-600 to-green-500 rounded-3xl p-8 overflow-hidden shadow-2xl shadow-green-900/20 text-white flex flex-col md:flex-row items-center gap-8 group hover:-translate-y-2 hover:shadow-3xl transition-all duration-500 ease-out">
                    <div
                        class="text-[120px] md:text-[160px] font-black leading-none opacity-20 select-none shrink-0 font-sans tracking-tighter mix-blend-overlay">
                        3</div>
                    <div class="relative z-10 text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3">Proven Track Record</h3>
                        <p class="text-base md:text-lg opacity-90 leading-relaxed font-medium">With a portfolio of
                            successful projects, Niva Ecotech has a track record that speaks to our commitment to
                            excellence.</p>
                    </div>
                </div>

                <!-- Item 5 (Green Card) - Left Column -->
                <div data-aos="fade-right" data-aos-delay="300"
                    class="relative bg-gradient-to-r from-green-600 to-green-500 rounded-3xl p-8 overflow-hidden shadow-2xl shadow-green-900/20 text-white flex flex-col md:flex-row items-center gap-8 group hover:-translate-y-2 hover:shadow-3xl transition-all duration-500 ease-out">
                    <div
                        class="text-[120px] md:text-[160px] font-black leading-none opacity-20 select-none shrink-0 font-sans tracking-tighter mix-blend-overlay">
                        5</div>
                    <div class="relative z-10 text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3">Turnkey Convenience</h3>
                        <p class="text-base md:text-lg opacity-90 leading-relaxed font-medium">Leave the complexities to
                            us. Our turnkey solutions free you from technicalities to focus on what you do best.</p>
                    </div>
                </div>

                <!-- Item 6 (Grey Card) - Right Column -->
                <div data-aos="fade-left" data-aos-delay="300"
                    class="relative bg-slate-100 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 md:text-right group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="md:order-2 text-[120px] md:text-[160px] font-black leading-none text-slate-300 select-none shrink-0 font-sans tracking-tighter group-hover:text-green-200 transition-colors duration-500">
                        6</div>
                    <div class="md:order-1 relative z-10 text-center md:text-right">
                        <h3 class="text-2xl md:text-3xl font-bold mb-3 text-slate-800">Transparent Communication</h3>
                        <p class="text-base md:text-lg text-slate-600 leading-relaxed">We believe in open and honest
                            communication. Throughout the project, we keep you informed for well-informed decisions.</p>
                    </div>
                </div>

            </div>

            <!-- CTA -->
            <div data-aos="zoom-in" data-aos-delay="400"
                class="alert bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-2xl mt-24 flex flex-col md:flex-row items-center justify-between gap-8 rounded-[2.5rem] border-none max-w-5xl mx-auto p-12 overflow-hidden relative pulse-glow">
                <!-- Background Pattern -->
                <div class="blob w-64 h-64 bg-green-500 top-0 right-0" style="animation-delay: 0.5s;"></div>
                <div
                    class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-green-400 via-transparent to-transparent">
                </div>

                <div class="flex items-center gap-6 relative z-10">
                    <div class="p-5 bg-green-500/20 rounded-full text-green-400 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            class="stroke-current w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-3xl mb-1">Let's power a brighter future.</h3>
                        <p class="text-white/60 text-lg">Ready to start your renewable energy journey?</p>
                    </div>
                </div>
                <div class="flex flex-col items-center md:items-end relative z-10">
                    <span class="text-xs font-bold tracking-[0.2em] uppercase text-green-400 mb-2">Call Us Now</span>
                    <a href="tel:+919890993201"
                        class="text-3xl md:text-4xl font-black font-mono hover:text-green-400 transition-colors border-b-2 border-transparent hover:border-green-400">+91
                        989 099 3201</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="relative py-6 overflow-hidden bg-slate-900" x-data="{ 
            stats: [
                { label: 'Years Experience', value: 9, current: 0, suffix: '', icon: 'calendar' },
                { label: 'Mega Watt', value: 2000, current: 0, suffix: '', icon: 'lightning' },
                { label: 'Satisfied Clients', value: 25, current: 0, suffix: '', icon: 'users' },
                { label: 'Complete Projects', value: 40, current: 0, suffix: '', icon: 'clipboard' }
            ],
            started: false,
            init() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !this.started) {
                            this.started = true;
                            this.startCounting();
                        }
                    });
                }, { threshold: 0.3 });
                observer.observe(this.$el);
            },
            startCounting() {
                this.stats.forEach(stat => {
                    const duration = 2000;
                    const start = performance.now();
                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        // Ease out cubic
                        const ease = 1 - Math.pow(1 - progress, 3);
                        stat.current = Math.floor(ease * stat.value);
                        if (progress < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                });
            }
        }">

        <!-- Background with Parallax Feel -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/brain.jpg') }}" alt="Neural Network Background"
                class="w-full h-full object-cover opacity-40 mix-blend-overlay" />
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-slate-900/80 to-black/90"></div>
            <!-- Animated overlay effect -->
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-30">
            </div>
        </div>

        <div class="relative z-10 container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-12 text-center">
                <template x-for="stat in stats">
                    <div
                        class="flex flex-col items-center group transform hover:-translate-y-2 transition-transform duration-300">
                        <!-- Icons -->
                        <div
                            class="mb-4 md:mb-6 p-3 md:p-4 rounded-full bg-white/5 border border-white/10 group-hover:bg-green-500/20 group-hover:border-green-500/50 transition-all duration-300 backdrop-blur-sm">
                            <svg x-show="stat.icon === 'calendar'"
                                class="w-6 h-6 md:w-8 md:h-8 text-white group-hover:text-green-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <svg x-show="stat.icon === 'lightning'"
                                class="w-8 h-8 text-white group-hover:text-green-400 transition-colors" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <svg x-show="stat.icon === 'users'"
                                class="w-8 h-8 text-white group-hover:text-green-400 transition-colors" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <svg x-show="stat.icon === 'clipboard'"
                                class="w-8 h-8 text-white group-hover:text-green-400 transition-colors" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>

                        <div
                            class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-2 md:mb-3 tracking-tight font-sans">
                            <span x-text="stat.current"></span><span x-show="stat.value < 100"
                                class="text-green-400">+</span>
                        </div>
                        <div class="text-xs md:text-sm font-bold text-slate-400 uppercase tracking-widest"
                            x-text="stat.label">
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about-section" class="py-8 md:py-12 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div data-aos="fade-right">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 rounded-full text-green-700 font-bold text-sm mb-6 border border-green-100">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        9+ Years Experience
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 text-slate-900 leading-tight">
                        Niva Ecotech is your ideal partner for <span class="gradient-text">renewable energy
                            solutions.</span>
                    </h2>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed font-medium">
                        Our expertise, comprehensive services, proven track record, client-centric approach, turnkey
                        convenience, and transparent communication set us apart.
                    </p>
                    <a href="{{ route('guest.portfolio.solar-parks') }}"
                        class="btn btn-lg rounded-full px-8 text-white font-bold bg-green-600 hover:bg-green-700 border-none shadow-xl hover:shadow-green-500/40 transition-all hover:-translate-y-1">
                        Explore Our Projects
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <!-- Right Media (Images) -->
                <div class="relative h-[500px] md:h-[600px] w-full overflow-visible" data-aos="fade-left">
                    <!-- Main Image - about-1 -->
                    <div
                        class="absolute top-5 md:top-10 right-0 w-full md:w-3/4 aspect-square rounded-[1.5rem] md:rounded-[2rem] overflow-hidden shadow-2xl z-10 border-2 md:border-4 border-white hover:scale-[1.02] transition-transform duration-700">
                        <img src="{{ asset('images/about-1.jpg') }}" alt="Niva Ecotech Renewable Energy Solutions"
                            class="w-full h-full object-cover">

                        <!-- Inner Image (about-2) positioned inside about-1 -->
                        <div
                            class="absolute top-0 left-0 w-1/2 aspect-square rounded-lg md:rounded-xl overflow-hidden shadow-xl border-2 md:border-3 border-white">
                            <img src="{{ asset('images/about-2.jpg') }}" alt="Solar Installation Detail"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="py-12 md:py-24 bg-slate-950 relative overflow-hidden">
        <div class="blob w-96 h-96 bg-green-950/40 bottom-10 left-10"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12 md:mb-20" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4">Our <span class="gradient-text">Leadership Team</span></h2>
                <p class="text-slate-400 text-base md:text-lg max-w-2xl mx-auto">Guiding Niva Ecotech towards pioneering sustainable energy solutions and ecological revolution.</p>
            </div>

            <!-- Team slider with marquee effect -->
            <div class="w-full overflow-hidden scroller relative py-4">
                <ul class="flex gap-8 w-max animate-scroll">
                    <!-- Item 1: Ajay Mundada -->
                    <li class="w-[320px] max-w-full relative rounded-2xl border flex-shrink-0 border-slate-700 p-6 transition-all duration-500 hover:scale-105 hover:shadow-2xl hover:shadow-green-500/20 group"
                        style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                        <div class="relative z-20">
                            <div class="relative w-28 h-28 mx-auto mb-5">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-green-400 to-green-600 rounded-full blur-md opacity-50 group-hover:opacity-75 transition-opacity">
                                </div>
                                <div
                                    class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-green-500 group-hover:border-green-400 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name=Ajay+Mundada&background=16a34a&color=fff&size=200"
                                        alt="Ajay Mundada" class="w-full h-full object-cover">
                                </div>
                            </div>
                            <div class="text-center">
                                <h3
                                    class="text-2xl text-white font-bold mb-2 group-hover:text-green-400 transition-colors">
                                    Ajay Mundada</h3>
                                <p class="text-green-400 text-sm font-semibold mb-2">Founder and CEO</p>
                                <div
                                    class="h-1 w-16 bg-gradient-to-r from-green-400 to-green-600 mx-auto mb-4 rounded-full">
                                </div>
                                <p class="text-slate-400 text-sm mb-5 line-clamp-2">Leading Niva Ecotech with vision and commitment.</p>
                                <div class="flex justify-center gap-4">
                                    <a href="#"
                                        class="w-10 h-10 rounded-full bg-slate-800/50 flex items-center justify-center text-slate-400 hover:bg-green-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <!-- Item 2: Aniruddha Pandit -->
                    <li class="w-[320px] max-w-full relative rounded-2xl border flex-shrink-0 border-slate-700 p-6 transition-all duration-500 hover:scale-105 hover:shadow-2xl hover:shadow-green-500/20 group"
                        style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                        <div class="relative z-20">
                            <div class="relative w-28 h-28 mx-auto mb-5">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-green-400 to-green-600 rounded-full blur-md opacity-50 group-hover:opacity-75 transition-opacity">
                                </div>
                                <div
                                    class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-green-500 group-hover:border-green-400 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name=Aniruddha+Pandit&background=16a34a&color=fff&size=200"
                                        alt="Aniruddha Pandit" class="w-full h-full object-cover">
                                </div>
                            </div>
                            <div class="text-center">
                                <h3
                                    class="text-2xl text-white font-bold mb-2 group-hover:text-green-400 transition-colors">
                                    Aniruddha Pandit</h3>
                                <p class="text-green-400 text-sm font-semibold mb-2">Vice President</p>
                                <div
                                    class="h-1 w-16 bg-gradient-to-r from-green-400 to-green-600 mx-auto mb-4 rounded-full">
                                </div>
                                <p class="text-slate-400 text-sm mb-5 line-clamp-2">Directing operations with excellence.</p>
                                <div class="flex justify-center gap-4">
                                    <a href="#"
                                        class="w-10 h-10 rounded-full bg-slate-800/50 flex items-center justify-center text-slate-400 hover:bg-green-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <!-- Item 3: Deepak Mundada -->
                    <li class="w-[320px] max-w-full relative rounded-2xl border flex-shrink-0 border-slate-700 p-6 transition-all duration-500 hover:scale-105 hover:shadow-2xl hover:shadow-green-500/20 group"
                        style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                        <div class="relative z-20">
                            <div class="relative w-28 h-28 mx-auto mb-5">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-green-400 to-green-600 rounded-full blur-md opacity-50 group-hover:opacity-75 transition-opacity">
                                </div>
                                <div
                                    class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-green-500 group-hover:border-green-400 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name=Deepak+Mundada&background=16a34a&color=fff&size=200"
                                        alt="Deepak Mundada" class="w-full h-full object-cover">
                                </div>
                            </div>
                            <div class="text-center">
                                <h3
                                    class="text-2xl text-white font-bold mb-2 group-hover:text-green-400 transition-colors">
                                    Deepak Mundada</h3>
                                <p class="text-green-400 text-sm font-semibold mb-2">Business Development Manager</p>
                                <div
                                    class="h-1 w-16 bg-gradient-to-r from-green-400 to-green-600 mx-auto mb-4 rounded-full">
                                </div>
                                <p class="text-slate-400 text-sm mb-5 line-clamp-2">Driving growth and client partnerships.</p>
                                <div class="flex justify-center gap-4">
                                    <a href="#"
                                        class="w-10 h-10 rounded-full bg-slate-800/50 flex items-center justify-center text-slate-400 hover:bg-green-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Hero Animation Component - Auto-playing like a video
        function heroAnimation() {
            return {
                frames: [],
                loaded: false,
                currentFrame: 0,
                canvas: null,
                ctx: null,
                frameCount: 120,
                originalFrameCount: 120,
                animationId: null,
                fps: 30, // 30 FPS for smooth playback
                isMobile: false,
                prefersReducedMotion: false,
                animationEnded: false,

                init() {
                    this.canvas = this.$refs.canvas;
                    if (!this.canvas) return;
                    this.ctx = this.canvas.getContext('2d');
                    this.isMobile = window.innerWidth < 768;
                    this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    // Set canvas to match viewport dimensions
                    this.resizeCanvas();
                    window.addEventListener('resize', () => this.resizeCanvas());

                    const startLoading = () => {
                        if (this.prefersReducedMotion || this.isMobile) {
                            // Just load and show last frame for mobile/reduced motion
                            this.loadSingleFrame();
                        } else {
                            // Load all frames and auto-play for desktop
                            this.preloadFrames();
                        }
                    };

                    if (document.readyState === 'complete') {
                        setTimeout(startLoading, 100); // Slight delay to ensure paint
                    } else {
                        window.addEventListener('load', () => setTimeout(startLoading, 100));
                    }
                },

                resizeCanvas() {
                    if (!this.canvas) return;
                    this.canvas.width = window.innerWidth;
                    this.canvas.height = window.innerHeight;
                    // Redraw current frame after resize
                    if (this.loaded && this.frames.length > 0) {
                        this.updateFrame(this.currentFrame);
                    }
                },

                loadSingleFrame() {
                    const img = new Image();
                    // Load the last frame (fully exploded view)
                    img.src = `{{ asset('sequence/ezgif-frame-120.jpg') }}`;
                    img.onload = () => {
                        this.ctx.drawImage(img, 0, 0, this.canvas.width, this.canvas.height);
                        this.loaded = true;
                        this.animationEnded = true;
                    };
                },

                preloadFrames() {
                    let loadedCount = 0;

                    for (let i = 1; i <= this.frameCount; i++) {
                        const img = new Image();
                        const frameNum = i.toString().padStart(3, '0');
                        img.src = `{{ asset('sequence/ezgif-frame-') }}${frameNum}.jpg`;

                        img.onload = () => {
                            loadedCount++;
                            if (loadedCount === this.frameCount) {
                                this.loaded = true;
                                this.frames.sort((a, b) => { // Ensure frames are ordered correctly by src
                                    return a.src.localeCompare(b.src, undefined, { numeric: true, sensitivity: 'base' });
                                });
                                this.startAnimation();
                            }
                        };
                        img.onerror = () => {
                            console.error(`Failed to load frame ${frameNum}`);
                            loadedCount++;
                            if (loadedCount === this.frameCount) {
                                this.loaded = true;
                                this.startAnimation();
                            }
                        };

                        this.frames.push(img);
                    }
                },

                startAnimation() {
                    const frameDelay = 1000 / this.fps;
                    let lastFrameTime = performance.now();

                    // Explicitly start at frame 0
                    this.currentFrame = 0;
                    this.updateFrame(0);

                    const animate = (currentTime) => {
                        const elapsed = currentTime - lastFrameTime;

                        if (elapsed >= frameDelay) {
                            // Advance frame
                            this.currentFrame++;

                            // Stop at end
                            if (this.currentFrame >= this.frames.length) {
                                this.currentFrame = this.frames.length - 1;
                                this.animationEnded = true;
                                this.updateFrame(this.currentFrame);
                                return;
                            }

                            this.updateFrame(this.currentFrame);
                            // Adjust for drift
                            lastFrameTime = currentTime - (elapsed % frameDelay);
                        }

                        this.animationId = requestAnimationFrame(animate);
                    };

                    this.animationId = requestAnimationFrame(animate);
                },

                updateFrame(frameIndex) {
                    if (frameIndex >= 0 && frameIndex < this.frames.length && this.frames[frameIndex].complete) {
                        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
                        this.ctx.drawImage(this.frames[frameIndex], 0, 0, this.canvas.width, this.canvas.height);
                    }
                }
            }
        }
    </script>
@endpush
