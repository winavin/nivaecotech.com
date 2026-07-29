@extends('layouts.guest')

@section('title', 'Rooftop Solar Portfolio - Niva Ecotech')
@section('description', 'Explore our extensive portfolio of rooftop solar installations for industries and residential societies.')

@push('styles')
    <style>
        #hero-section {
            background-image: url('{{ asset('images/rooftop_solar_banner.png') }}');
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
                Rooftop <span class="text-green-400">Installations</span>
            </h1>
            <p class="text-lg md:text-2xl text-white/90 font-medium max-w-3xl mx-auto">
                Leveraging Rooftop Space for Efficient Electricity Production in Industries and Residential Societies.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 md:py-24 bg-white" x-data="projectsData()">
        <div class="container mx-auto px-4 max-w-7xl">
            <div id="projects-header" class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-green-600 font-bold uppercase tracking-widest text-sm mb-2">WE ARE PROUD OF OUR</h3>
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900">
                    Happy Clients and their <span class="gradient-text">Rooftop Installations</span>
                </h2>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="projects-grid">
                <template x-for="project in paginatedProjects" :key="project.name">
                    <div class="group bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden hover:-translate-y-1"
                        data-aos="fade-up">
                        <div
                            class="bg-white p-4 flex items-center justify-center h-48 relative overflow-hidden border-b border-slate-50">
                            <img :src="project.image" :alt="project.name"
                                class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105"
                                @error="$el.src = '{{ asset('images/placeholder.jpg') }}'">
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-slate-800 leading-tight mb-1 text-lg" x-text="project.name"></h3>
                            <p class="text-xs text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-text="project.location"></span>
                            </p>
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                <span class="text-xs font-medium text-slate-500">Capacity</span>
                                <span class="text-xl font-black text-green-600"
                                    x-html="formatCapacity(project.capacity)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Pagination Controls -->
            <div class="flex justify-center items-center gap-2 mt-12" x-show="totalPages > 1">
                <button class="btn btn-sm btn-circle btn-ghost" :disabled="currentPage === 1"
                    @click="currentPage--; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <template x-for="page in totalPages" :key="page">
                    <button class="btn btn-sm btn-circle"
                        :class="currentPage === page ? 'btn-neutral text-white' : 'btn-ghost'"
                        @click="currentPage = page; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                        x-text="page">
                    </button>
                </template>

                <button class="btn btn-sm btn-circle btn-ghost" :disabled="currentPage === totalPages"
                    @click="currentPage++; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('projectsData', () => ({
                projects: [
                    { name: 'SEINUMERO NIRMAN PRIVATE LIMITED', location: 'KHED SHIVAPUR', capacity: '0.91 MWh' },
                    { name: 'MAHALAXMI METALS', location: 'SHIROLI MIDC', capacity: '0.80 MWh' },
                    { name: 'PADMAVATI ENGINEERING', location: 'CHAKAN MIDC', capacity: '72 kWh' },
                    { name: 'HEMDEEP ENTERPRISES', location: 'MIRAJ', capacity: '70 kWh' },
                    { name: 'RONAK TEXTILES', location: 'HATGANANGALE', capacity: '70 kWh' },
                    { name: 'PRADIP YADAV', location: 'KARAD', capacity: '7 kWh' },
                    { name: 'SUPER AUTO INDIA LIMITED', location: 'CHAKAN MIDC', capacity: '0.60 MWh' },
                    { name: 'ASHAPURA METALLICS', location: 'SHIROLI MIDC', capacity: '60 kWh' },
                    { name: 'HOTEL MAHENDRA', location: 'GOTE, KARAD', capacity: '60 kWh' },
                    { name: 'LITENS AUTOMOTIVE', location: 'CHAKAN MIDC', capacity: '60 kWh' },
                    { name: 'SHRI GANESH ENGINEERING WORKS', location: 'CHAKAN MIDC', capacity: '0.55 MWh' },
                    { name: 'MENON PISTONS', location: 'SHIROLI MIDC', capacity: '0.54 MWh' },
                    { name: 'FINOLEX PLASSON', location: 'URSE', capacity: '0.53 MWh' },
                    { name: 'NEW SOLID PRINTERS', location: 'MIRAJ', capacity: '50 kWh' },
                    { name: 'DR SATISH SHINDE', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'FATTESINGH JADHAV', location: 'SAIDAPUR', capacity: '5 kWh' },
                    { name: 'GRAMPANCHAYAT SAIDAPUR', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'JAYANT PATIL', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'PD GURAV', location: 'BANWADI', capacity: '5 kWh' },
                    { name: 'RAJENDRA SHINDE', location: 'KESE', capacity: '5 kWh' },
                    { name: 'SATISH PATIL', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'SAURABH PATIL', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'SUBHASHRAO PATIL', location: 'KARAD', capacity: '5 kWh' },
                    { name: 'VEERESHA CASTINGS', location: 'KUPWAD', capacity: '455 kWh' },
                    { name: 'KW POLYPACK', location: 'SHIRUR', capacity: '410 kWh' },
                    { name: 'SAPRE AUTO ANCILARY', location: 'SHIROLI MIDC', capacity: '360 kWh' },
                    { name: 'ADM JOINFLEX PRIVATE LIMITED', location: 'CHAKAN MIDC', capacity: '340 kWh' },
                    { name: 'KUTWAL FOODS', location: 'SHIRUR', capacity: '310 kWh' },
                    { name: 'APAL GAON', location: 'BELDARE', capacity: '30 kWh' },
                    { name: 'DR DHANAJAY THORAT', location: 'KARVE', capacity: '3 kWh' },
                    { name: 'DEEKSHA EXPORTS', location: 'CHAKAN MIDC', capacity: '270 kWh' },
                    { name: 'DALVI GROUP', location: 'KARAD', capacity: '240 kWh' },
                    { name: 'KASTURI FOUNDRY', location: 'KAGAL', capacity: '2.00 MWh' },
                    { name: 'MENON PISTONS AND RINGS', location: 'SHIROLI MIDC', capacity: '2.00 MWh' },
                    { name: 'SAMUDRA ELECTRONICS PRIVATE LIMITED', location: 'BARAMATI', capacity: '200 kWh' },
                    { name: 'UNITY BUILDERS', location: 'SURLI', capacity: '200 kWh' },
                    { name: 'HOTEL ALANKAR', location: 'KARAD', capacity: '20 kWh' },
                    { name: 'SAU. VENUTAI CHAVAN SMARAK TRUST', location: 'KARAD', capacity: '20 kWh' },
                    { name: 'SUMIT PACKAGING', location: 'CHAKAN MIDC', capacity: '170 kWh' },
                    { name: 'RAVICAM MANUFACTURING', location: 'SHIROLI MIDC', capacity: '151 kWh' },
                    { name: 'BAJAJ CASTINGS', location: 'CHAKAN MIDC', capacity: '150 kWh' },
                    { name: 'HOTEL SSK SOLITAIRE', location: 'NASHIK', capacity: '150 kWh' },
                    { name: 'SIDDHIVINAYAK HOSPITAL', location: 'NASHIK', capacity: '150 kWh' },
                    { name: 'JAGADEESH CASTINGS', location: 'MIRAJ', capacity: '120 kWh' },
                    { name: 'RAVIKIRAN PAPER', location: 'CHANDGAD', capacity: '1.06 MWh' },
                    { name: 'MICROHONE INDUSTRIES', location: 'KUPWAD', capacity: '100 kWh' },
                    { name: 'TILAK HIGHSCHOOL', location: 'KARAD', capacity: '10 kWh' },
                    { name: 'TRIMURTI PETROLEUM', location: 'VATHAR', capacity: '10 kWh' },
                ],
                currentPage: 1,
                itemsPerPage: 12,

                get totalPages() {
                    return Math.ceil(this.projects.length / this.itemsPerPage);
                },

                get paginatedProjects() {
                    const start = (this.currentPage - 1) * this.itemsPerPage;
                    const end = start + this.itemsPerPage;
                    return this.projects.slice(start, end).map(project => ({
                        ...project,
                        image: this.getImageUrl(project.name)
                    }));
                },

                getImageUrl(name) {
                    const filename = name.toLowerCase()
                        .replace(/\s+/g, '-') // Replace spaces with dashes
                        .replace(/[().]/g, '') // Remove parentheses and dots
                        .replace(/--+/g, '-') // Remove multiple dashes
                        .trim();

                    return `{{ asset('images/esteemed-clients') }}/${filename}.jpg`;
                },

                formatCapacity(capacity) {
                    const parts = capacity.match(/([\d\.]+)\s*(\w+)/);
                    if (parts) {
                        return `${parts[1]} <span class="text-xs text-green-600/70 font-bold">${parts[2]}</span>`;
                    }
                    return capacity;
                }
            }))
        })
    </script>
@endpush
