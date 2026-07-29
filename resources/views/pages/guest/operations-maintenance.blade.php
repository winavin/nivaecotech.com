@extends('layouts.guest')

@section('title', 'Operations & Maintenance - Niva Ecotech')
@section('description', 'Solar Operations and Maintenance (O&M) Services by Niva Ecotech. Optimizing Longevity and Performance through expert solar project maintenance.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/operations_maintenance_banner.png') }}');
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
                Operations and <span class="block text-green-400">Maintenance</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-3xl mx-auto">
                Optimizing Longevity and Performance through Project Operations and Maintenance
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
                        India\'s trusted <span class="gradient-text">Solar Maintenance Service Provider</span>
                    </h2>

                    <div class="prose prose-lg text-slate-600 leading-relaxed font-sans text-lg space-y-6"
                        data-aos="fade-up" data-aos-delay="100">
                        <p>
                            In the realm of solar energy, the journey doesn\'t end with the installation of panels and
                            infrastructure. Instead, it marks the beginning of a crucial phase: solar project Operations
                            and Maintenance (O&M). As the sun\'s rays power your investment, a robust O&M strategy
                            becomes paramount to ensure long-term efficiency and returns.
                        </p>

                        <p>
                            Efficient O&M is the linchpin of solar project sustainability. It encompasses a
                            comprehensive range of tasks, from regular inspections and cleaning to performance analysis
                            and troubleshooting. Beyond preventing potential issues, diligent O&M enhances energy
                            output, safeguards equipment longevity, and maximizes your return on investment.
                        </p>

                        <div class="bg-green-50 p-6 rounded-2xl border-l-4 border-green-500 my-8">
                            <p class="mb-0 text-slate-700 italic font-medium">
                                "Partnering with seasoned professionals for O&M offers several advantages. Experienced
                                teams possess an acute understanding of solar technologies and are equipped to swiftly
                                address any technical or operational challenges."
                            </p>
                        </div>

                        <p>
                            By conducting routine check-ups and promptly responding to anomalies, they guarantee that
                            your solar project operates at peak capacity. A proactive O&M approach guarantees a solar
                            project\'s longevity and profitability. Regular assessments, fine-tuning, and swift
                            intervention ensure consistent energy generation, enabling your project to stand as a beacon
                            of sustainable energy for years to come.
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
