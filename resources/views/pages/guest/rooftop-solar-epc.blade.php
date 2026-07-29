@extends('layouts.guest')

@section('title', 'Rooftop Solar EPC - Niva Ecotech')
@section('description', 'Rooftop Solar EPC Solutions by Niva Ecotech. Leveraging Rooftop Space for Efficient Electricity Production in Industries and Residential Societies.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/rooftop_solar_banner.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
@endpush

@section('content')
    <!-- Page Hero Section -->
    <section id="hero-section" class="relative min-h-screen w-full flex items-center justify-center">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-slate-900/40"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto" data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                Rooftop Solar <span class="block text-green-400">Solutions</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-3xl mx-auto">
                Leveraging Rooftop Space for Efficient Electricity Production in Industries and Residential Societies.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                <!-- Main Text Content -->
                <div class="lg:col-span-8 order-2 lg:order-1">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-8" data-aos="fade-up">
                        India\'s trusted <span class="gradient-text">rooftop solar developer</span>
                    </h2>

                    <div class="prose prose-lg text-slate-600 leading-relaxed font-sans text-lg space-y-6"
                        data-aos="fade-up" data-aos-delay="100">
                        <p>
                            Niva Ecotech stands as a trailblazing force, having orchestrated the seamless installation
                            of more than 300 MW of transformative rooftop solar projects for some of India\'s most
                            esteemed enterprises and prominent educational institutions. Our commitment is rooted in a
                            simple yet profound concept: the conversion of idle rooftop space into a dynamic source of
                            electricity generation and revenue accumulation.
                        </p>

                        <p>
                            Across diverse industries, the potential for untapped rooftop space is striking. It is
                            within this overlooked expanse that Niva Ecotech sees the canvas for innovation and
                            sustainability. By seamlessly integrating solar power infrastructure, we offer a tangible
                            solution for businesses and residential societies to unlock the latent value of their
                            rooftops. This metamorphosis not only empowers them to become active participants in the
                            clean energy transition but also presents a substantial financial advantage.
                        </p>

                        <div class="bg-green-50 p-6 rounded-2xl border-l-4 border-green-500 my-8">
                            <p class="mb-0 text-slate-700 italic font-medium">
                                "Niva Ecotech envisions a future where rooftops cease to be dormant spaces, but rather
                                vibrant contributors to sustainable growth, seamlessly intertwining economic prudence
                                with ecological mindfulness."
                            </p>
                        </div>

                        <p>
                            The advantages are multifaceted. As solar power plants find their place atop these
                            previously underutilized surfaces, businesses can experience a remarkable reduction in
                            energy expenditures, often ranging from 30% to 60%. Beyond mere cost savings, this renewable
                            energy initiative contributes to environmental stewardship, enhancing corporate social
                            responsibility profiles.
                        </p>
                    </div>

                    <div class="mt-12" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ route('guest.contact') }}"
                            class="inline-flex items-center gap-2 btn btn-lg bg-slate-900 hover:bg-slate-800 text-white border-none rounded-full px-8 shadow-xl hover:-translate-y-1 transition-all">
                            Request a callback
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Sidebar / Right Rail -->
                <div class="lg:col-span-4 order-1 lg:order-2 space-y-8">
                    <!-- Experience Card -->
                    <div class="bg-slate-900 text-white p-8 rounded-[2rem] shadow-2xl relative overflow-hidden group"
                        data-aos="fade-left">
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-green-500 rounded-bl-full opacity-20 transition-transform group-hover:scale-150 duration-700 ease-in-out">
                        </div>

                        <div class="relative z-10">
                            <div class="text-5xl font-black text-green-400 mb-2">9+</div>
                            <div class="text-xl font-bold mb-6 tracking-wide">Years Experience</div>

                            <p class="text-white/80 mb-6 leading-relaxed">
                                Niva Ecotech is your ideal partner for renewable energy solutions. Our expertise,
                                comprehensive services, proven track record, client-centric approach, turnkey
                                convenience, and transparent communication set us apart.
                            </p>

                            <a href="{{ route('guest.portfolio.solar-parks') }}"
                                class="btn btn-outline btn-accent text-green-400 hover:bg-green-400 hover:text-slate-900 w-full rounded-xl group-hover:bg-green-400 group-hover:text-slate-900 transition-all">
                                Explore Our Projects
                            </a>
                        </div>
                    </div>

                    <!-- Contact Card -->
                    <div class="bg-gradient-to-br from-green-600 to-green-700 text-white p-8 rounded-[2rem] shadow-2xl"
                        data-aos="fade-left" data-aos-delay="100">
                        <h3 class="text-2xl font-bold mb-4">GET IN TOUCH</h3>
                        <p class="mb-6 text-white/90">Ready to start your solar journey? Contact our experts today.</p>
                        <a href="{{ route('guest.contact') }}"
                            class="btn bg-white text-green-700 hover:bg-slate-100 border-none w-full rounded-xl font-bold">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
