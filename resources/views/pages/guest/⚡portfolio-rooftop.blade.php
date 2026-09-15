<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Rooftop Solar Portfolio - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Explore our extensive portfolio of rooftop solar installations for industries and residential societies.',
        ];
    }
}; ?>

<div>
<!-- Page Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Distributed Solar Â· C&amp;I Â· 300+ MW</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Rooftop Solar <em>Installations</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Transforming idle commercial &amp; industrial roof space into high-yield clean electricity generators across India.
        </p>
    </div>
</section>

@php
$rooftopImages = [
    'portfolio/rooftop-solar-1.jpg',
    'portfolio/rooftop-solar-2.jpg',
    'portfolio/rooftop-menon-pistons.jpg',
    'portfolio/rooftop-sanstar.jpg',
    'portfolio/rooftop-menon-pistons-rings.jpg',
    'hero/4_SolarPark-banner.jpg',
    'hero/5_Rooftop.jpg',
    'rooftop_solar_banner.png',
];

$rooftopRawProjects = [
    ['name' => 'MAKS', 'location' => 'PUNE, MAHARASHTRA', 'capacity' => '350 kWh', 'logo' => 'maks.png'],
    ['name' => 'SHRI POWER- SP COLLEGE', 'location' => 'PUNE, MAHARASHTRA', 'capacity' => '120 kWh', 'logo' => 'shri-power-sp-college.png'],
    ['name' => 'SEINUMERO NIRMAN PRIVATE LIMITED', 'location' => 'KHED SHIVAPUR, PUNE', 'capacity' => '0.91 MWh', 'logo' => 'seinumero-nirman-private-limited.jpg'],
    ['name' => 'MAHALAXMI METALS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '0.80 MWh', 'logo' => 'default.jpg'],
    ['name' => 'PADMAVATI ENGINEERING', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '72 kWh', 'logo' => 'default.jpg'],
    ['name' => 'HEMDEEP ENTERPRISES', 'location' => 'MIRAJ MIDC', 'capacity' => '70 kWh', 'logo' => 'default.jpg'],
    ['name' => 'RONAK TEXTILES', 'location' => 'HATKANANGALE, KOLHAPUR', 'capacity' => '70 kWh', 'logo' => 'default.jpg'],
    ['name' => 'PRADIP YADAV', 'location' => 'KARAD', 'capacity' => '7 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SUPER AUTO INDIA LIMITED', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '0.60 MWh', 'logo' => 'default.jpg'],
    ['name' => 'ASHAPURA METALLICS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '60 kWh', 'logo' => 'default.jpg'],
    ['name' => 'HOTEL MAHENDRA', 'location' => 'GOTE, KARAD', 'capacity' => '60 kWh', 'logo' => 'default.jpg'],
    ['name' => 'LITENS AUTOMOTIVE', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '60 kWh', 'logo' => 'litens-automotive.jpg'],
    ['name' => 'SHRI GANESH ENGINEERING WORKS', 'location' => 'CHAKAN MIDC', 'capacity' => '0.55 MWh', 'logo' => 'default.jpg'],
    ['name' => 'MENON PISTONS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '0.54 MWh', 'logo' => 'menon-pistons.jpg'],
    ['name' => 'FINOLEX PLASSON', 'location' => 'URSE, PUNE', 'capacity' => '0.53 MWh', 'logo' => 'finolex-plasson.jpg'],
    ['name' => 'NEW SOLID PRINTERS', 'location' => 'MIRAJ MIDC', 'capacity' => '50 kWh', 'logo' => 'default.jpg'],
    ['name' => 'DR SATISH SHINDE', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'FATTESINGH JADHAV', 'location' => 'SAIDAPUR', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'GRAMPANCHAYAT SAIDAPUR', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'JAYANT PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'PD GURAV', 'location' => 'BANWADI, KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'RAJENDRA SHINDE', 'location' => 'KESE', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SATISH PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SAURABH PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SUBHASHRAO PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
    ['name' => 'KW POLYPACK', 'location' => 'SHIRUR MIDC', 'capacity' => '410 kWh', 'logo' => 'kw-polypack.jpg'],
    ['name' => 'SAPRE AUTO ANCILARY', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '360 kWh', 'logo' => 'sapre-auto-ancilary.jpg'],
    ['name' => 'ADM JOINFLEX PRIVATE LIMITED', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '340 kWh', 'logo' => 'adm-joinflex-private-limited.jpg'],
    ['name' => 'KUTWAL FOODS', 'location' => 'SHIRUR, PUNE', 'capacity' => '310 kWh', 'logo' => 'default.jpg'],
    ['name' => 'APAL GAON', 'location' => 'BELDARE', 'capacity' => '30 kWh', 'logo' => 'default.jpg'],
    ['name' => 'DR DHANAJAY THORAT', 'location' => 'KARVE', 'capacity' => '3 kWh', 'logo' => 'default.jpg'],
    ['name' => 'DEEKSHA EXPORTS', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '270 kWh', 'logo' => 'deeksha-exports.jpg'],
    ['name' => 'DALVI GROUP', 'location' => 'KARAD', 'capacity' => '240 kWh', 'logo' => 'default.jpg'],
    ['name' => 'KASTURI FOUNDRY', 'location' => 'KAGAL MIDC, KOLHAPUR', 'capacity' => '2.00 MWh', 'logo' => 'kasturi-foundry.jpg'],
    ['name' => 'MENON PISTONS AND RINGS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '2.00 MWh', 'logo' => 'menon-pistons-and-rings.jpg'],
    ['name' => 'SAMUDRA ELECTRONICS PRIVATE LIMITED', 'location' => 'BARAMATI MIDC', 'capacity' => '200 kWh', 'logo' => 'samudra-electronics-private-limited.jpg'],
    ['name' => 'UNITY BUILDERS', 'location' => 'SURLI', 'capacity' => '200 kWh', 'logo' => 'default.jpg'],
    ['name' => 'HOTEL ALANKAR', 'location' => 'KARAD', 'capacity' => '20 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SAU. VENUTAI CHAVAN SMARAK TRUST', 'location' => 'KARAD', 'capacity' => '20 kWh', 'logo' => 'default.jpg'],
    ['name' => 'SUMIT PACKAGING', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '170 kWh', 'logo' => 'sumit-packaging.jpg'],
    ['name' => 'RAVICAM MANUFACTURING', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '151 kWh', 'logo' => 'ravicam-manufacturing.jpg'],
    ['name' => 'BAJAJ CASTINGS', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '150 kWh', 'logo' => 'bajaj-castings.jpg'],
    ['name' => 'HOTEL SSK SOLITAIRE', 'location' => 'NASHIK', 'capacity' => '150 kWh', 'logo' => 'hotel-ssk-solitaire.jpg'],
    ['name' => 'SIDDHIVINAYAK HOSPITAL', 'location' => 'NASHIK', 'capacity' => '150 kWh', 'logo' => 'siddhivinayak-hospital.jpg'],
    ['name' => 'JAGADEESH CASTINGS', 'location' => 'MIRAJ MIDC', 'capacity' => '120 kWh', 'logo' => 'jagadeesh-castings.jpg'],
    ['name' => 'RAVIKIRAN PAPER', 'location' => 'CHANDGAD, KOLHAPUR', 'capacity' => '1.06 MWh', 'logo' => 'ravikiran-paper.jpg'],
    ['name' => 'MICROHONE INDUSTRIES', 'location' => 'KUPWAD, SANGLI', 'capacity' => '100 kWh', 'logo' => 'default.jpg'],
    ['name' => 'TILAK HIGHSCHOOL', 'location' => 'KARAD', 'capacity' => '10 kWh', 'logo' => 'default.jpg'],
    ['name' => 'TRIMURTI PETROLEUM', 'location' => 'VATHAR', 'capacity' => '10 kWh', 'logo' => 'default.jpg'],
];

$rooftopProjects = array_map(function ($project, $index) use ($rooftopImages) {
    return [
        'name' => $project['name'],
        'location' => $project['location'],
        'capacity' => $project['capacity'],
        'logo' => asset('images/clients/' . $project['logo']),
        'image' => asset('images/' . $rooftopImages[$index % count($rooftopImages)]),
    ];
}, $rooftopRawProjects, array_keys($rooftopRawProjects));

$rooftopPreloadImages = [];
foreach ($rooftopProjects as $project) {
    $rooftopPreloadImages[] = $project['image'];
    $rooftopPreloadImages[] = $project['logo'];
}
$rooftopPreloadImages = array_values(array_unique($rooftopPreloadImages));
@endphp

@push('preload')
    <link rel="preload" as="image" href="{{ $rooftopProjects[0]['image'] }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ $rooftopProjects[0]['logo'] }}">
    <script>
        (function() {
            var rooftopImgs = @json($rooftopPreloadImages);
            rooftopImgs.forEach(function(src) {
                var img = new Image();
                img.decoding = 'async';
                img.src = src;
            });
        })();
    </script>
@endpush

<!-- Main Content Section -->
<section class="light" style="background: var(--paper);" x-data="rooftopProjectsData()">
    <div class="wrap">
        <div id="projects-header" class="section-head reveal" style="text-align: center; max-width: 760px; margin: 0 auto 44px;">
            <p class="eyebrow" style="justify-content: center;">Delivered C&amp;I Solar Rooftops</p>
            <h2>Trusted by 40+ Industry Leaders</h2>
            <p>Bespoke leak-proof structural engineering, Tier-1 PV modules, and turnkey DISCOM net-metering synchronization.</p>
        </div>

        <!-- Projects Grid -->
        <div class="portfolio-grid" id="projects-grid">
            <template x-for="(project, index) in paginatedProjects" :key="index">
                <div class="portfolio-card reveal in">
                    <div class="portfolio-image-wrap">
                        <img :src="project.image" :alt="project.name"
                            x-on:error="$el.src = '{{ asset('images/rooftop_solar_banner.png') }}'" loading="eager" decoding="async">
                    </div>
                    <div class="portfolio-body">
                        <div class="portfolio-title-row">
                            <div class="portfolio-client-logo">
                                <img :src="project.logo" :alt="project.name + ' Logo'"
                                    x-on:error="$el.src = '{{ asset('images/Logo.svg') }}'" loading="eager" decoding="async">
                            </div>
                            <h4 x-text="project.name" style="font-size: 14px; line-height: 1.25;"></h4>
                        </div>
                        <div class="portfolio-location">
                            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span x-text="project.location"></span>
                        </div>
                        <div class="portfolio-meta">
                            <span class="label">Capacity</span>
                            <span class="val" x-html="formatCapacity(project.capacity)"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 48px;" x-show="totalPages > 1">
            <button class="btn btn-ghost" style="padding: 8px 14px; border-radius: 8px; border-color: var(--line-light); color: var(--deep);" :disabled="currentPage === 1"
                @click="currentPage--; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                &larr; Prev
            </button>

            <template x-for="page in totalPages" :key="page">
                <button
                    style="width: 38px; height: 38px; border-radius: 8px; border: 1px solid var(--line-light); font-family: var(--font-mono); font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="currentPage === page ? 'background: var(--brand-gradient); color: var(--ink); border-color: transparent;' : 'background: var(--white); color: var(--ink);'"
                    @click="currentPage = page; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                    x-text="page">
                </button>
            </template>

            <button class="btn btn-ghost" style="padding: 8px 14px; border-radius: 8px; border-color: var(--line-light); color: var(--deep);" :disabled="currentPage === totalPages"
                @click="currentPage++; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                Next &rarr;
            </button>
        </div>

        <!-- Bottom CTA -->
        <div class="cta-banner reveal" style="margin-top: 60px;">
            <div class="cta-banner-content">
                <h3>Transform your factory or warehouse roof.</h3>
                <p>Request a customized 3D shadow analysis and solar yield estimate for your facility.</p>
            </div>
            <div class="cta-banner-actions">
                <span class="cta-phone-label">Call Our Engineers</span>
                <a href="tel:+919404366896" class="cta-phone-link">+91 9404 366 896</a>
                <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="margin-top: 6px;">
                    Request Rooftop Audit
                </x-guest.button>
            </div>
        </div>
    </div>
</section>

    <script>
        (function() {
            function initRooftopProjects() {
                if (window.Alpine) {
                    Alpine.data('rooftopProjectsData', () => ({
                        projects: @json($rooftopProjects, JSON_UNESCAPED_SLASHES),
                        currentPage: 1,
                        itemsPerPage: 12,

                        get totalPages() {
                            return Math.ceil(this.projects.length / this.itemsPerPage);
                        },

                        get paginatedProjects() {
                            const start = (this.currentPage - 1) * this.itemsPerPage;
                            const end = start + this.itemsPerPage;
                            return this.projects.slice(start, end);
                        },

                        formatCapacity(capacity) {
                            const parts = capacity.match(/([\d\.]+)\s*(\w+)/);
                            if (parts) {
                                return `${parts[1]} <small style="color:var(--copper);font-weight:600;font-size:11px;">${parts[2]}</small>`;
                            }
                            return capacity;
                        }
                    }));
                }
            }

            if (window.Alpine) {
                initRooftopProjects();
            } else {
                document.addEventListener('alpine:init', initRooftopProjects);
            }
        })();
    </script>
</div>

