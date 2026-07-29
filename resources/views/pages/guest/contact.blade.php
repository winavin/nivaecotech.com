@extends('layouts.guest')

@section('title', 'Contact Us - Niva Ecotech')
@section('description', 'Get in touch with Niva Ecotech for sustainable energy solutions. We are here to assist you with your solar projects.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/contact_us_banner.png') }}');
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
                Contact <span class="text-green-400">Us</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-2xl mx-auto">
                Ready to start your sustainability journey? We are here to answer your questions and help you every step
                of the way.
            </p>
        </div>
    </section>

    <!-- Main Contact Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">

                <!-- Left Column: Contact Info -->
                <div class="space-y-10" data-aos="fade-right">
                    <div>
                        <span class="text-green-600 font-bold tracking-wider uppercase text-sm mb-2 block">Get in Touch</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Let's discuss your <span class="gradient-text">green future</span></h2>
                        <p class="text-slate-600 text-lg leading-relaxed">
                            Whether you're looking for a consultation, have a question about our services, or just want
                            to say hello, we'd love to hear from you.
                        </p>
                    </div>

                    <!-- Info Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Headquarter -->
                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 hover:shadow-lg transition-all group">
                            <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-xl text-slate-800 mb-2">Headquarter</h3>
                            <p class="text-slate-600 text-sm leading-relaxed">
                                2nd Floor, Monte Rosa, 205 A & B, Sinhgad Rd, Hingne Khurd,<br>
                                Pune, Maharashtra 411051
                            </p>
                        </div>

                        <!-- Contact -->
                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 hover:shadow-lg transition-all group">
                            <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-xl text-slate-800 mb-2">Direct Contact</h3>
                            <div class="space-y-1">
                                <p class="text-slate-600 text-sm"><span class="font-semibold text-slate-900">Ajay Mundada:</span> +91 989 099 3201</p>
                                <p class="text-slate-600 text-sm"><span class="font-semibold text-slate-900">Email:</span> info@nivaecotech.com</p>
                            </div>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="h-64 md:h-80 w-full rounded-3xl overflow-hidden shadow-lg border border-slate-200">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.3941470473917!2d73.81881531489269!3d18.511099987414457!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf8f7d882093%3A0x62479603094d8205!2sPinnac%20Apartments!5e0!3m2!1sen!2sin!4v1628585461245!5m2!1sen!2sin"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <!-- Right Column: Contact Form -->
                <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl border border-slate-100 lg:sticky lg:top-24"
                    data-aos="fade-left">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Send us a message</h3>
                    <form class="space-y-6" onsubmit="event.preventDefault(); alert('Message sent successfully!');">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-control">
                                <label class="label text-slate-600 font-medium mb-2">First Name</label>
                                <input type="text" placeholder="John" required
                                    class="input input-bordered w-full bg-slate-50 focus:bg-white border-slate-200 focus:border-green-500 rounded-xl" />
                            </div>
                            <div class="form-control">
                                <label class="label text-slate-600 font-medium mb-2">Last Name</label>
                                <input type="text" placeholder="Doe" required
                                    class="input input-bordered w-full bg-slate-50 focus:bg-white border-slate-200 focus:border-green-500 rounded-xl" />
                            </div>
                        </div>

                        <div class="form-control">
                            <label class="label text-slate-600 font-medium mb-2">Email Address</label>
                            <input type="email" placeholder="john@example.com" required
                                class="input input-bordered w-full bg-slate-50 focus:bg-white border-slate-200 focus:border-green-500 rounded-xl" />
                        </div>

                        <div class="form-control">
                            <label class="label text-slate-600 font-medium mb-2">Subject</label>
                            <select required
                                class="select select-bordered w-full bg-slate-50 focus:bg-white border-slate-200 focus:border-green-500 rounded-xl text-slate-600">
                                <option disabled selected>Select a topic</option>
                                <option>Solar Park Development</option>
                                <option>Rooftop Solar</option>
                                <option>Operations & Maintenance</option>
                                <option>General Inquiry</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label text-slate-600 font-medium mb-2">Message</label>
                            <textarea required
                                class="textarea textarea-bordered h-32 w-full bg-slate-50 focus:bg-white border-slate-200 focus:border-green-500 rounded-xl"
                                placeholder="How can we help you?"></textarea>
                        </div>

                        <button type="submit"
                            class="btn btn-lg w-full bg-slate-900 hover:bg-green-600 text-white border-none rounded-xl transition-all shadow-xl hover:-translate-y-1">
                            Send Message
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection
