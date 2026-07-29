@extends('layouts.guest')

@section('title', 'Fund Raising - Niva Ecotech')
@section('description', 'Solar Project Fund Raising Services by Niva Ecotech. Specialized financial solutions to propel solar projects towards successful implementation.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/fund_raising_banner.png') }}');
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
        <div class="absolute inset-0 bg-slate-900/60"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto" data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                Fund <span class="block text-green-400">Raising</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-3xl mx-auto">
                Elevate your solar ambitions with our specialized fund-raising services tailored to propel solar
                projects towards successful implementation.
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
                        Elevating Solar Initiatives through <span class="gradient-text">Strategic Funding</span>
                    </h2>

                    <div class="prose prose-lg text-slate-600 leading-relaxed font-sans text-lg space-y-6"
                        data-aos="fade-up" data-aos-delay="100">
                        <p>
                            In the dynamic realm of sustainable energy, securing funding for solar projects has emerged
                            as a pivotal focus for environmentally-conscious investors and advocates of ESG principles.
                            Various regions have adopted fixed tariffs for solar-generated electricity, fostering an
                            encouraging environment for financing renewable energy endeavors. These incentives, coupled
                            with the broader positive trajectory of the renewable sector, point toward promising and
                            consistent returns on investment.
                        </p>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8 mb-4">A Leading Partner in Solar Fundraising:
                        </h3>
                        <p>
                            Our team stands as a seasoned corporate finance advisor, specializing in solar fundraising
                            and debt arrangement for solar power ventures on a global scale. Recognizing the
                            significance of solar project funding in shaping the energy landscape, we are dedicated to
                            skillfully navigating the complexities of capital allocation to maximize investor returns.
                            Our expertise becomes particularly crucial in optimizing project development by effectively
                            managing capital costs.
                        </p>

                        <div class="bg-green-50 p-6 rounded-2xl border-l-4 border-green-500 my-8">
                            <p class="mb-0 text-slate-700 italic font-medium">
                                "Our tailored funding strategies are designed to align with the distinctive
                                characteristics of each project. By focusing on ventures that are at advanced stages of
                                readiness, we ensure a streamlined process that brings projects closer to realization."
                            </p>
                        </div>

                        <h3 class="text-2xl font-bold text-slate-800 mt-8 mb-4">Tailored Approaches to Solar Funding:
                        </h3>
                        <p>
                            We understand that solar projects often require a strategic interplay of equity and debt.
                            Our tailored funding strategies are designed to align with the distinctive characteristics
                            of each project. By focusing on ventures that are at advanced stages of readiness, we ensure
                            a streamlined process that brings projects closer to realization. Our transparent and
                            efficient approach to fundraising ensures that your solar project receives the financial
                            support it needs to thrive.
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
