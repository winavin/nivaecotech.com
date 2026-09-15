<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Solar Parks Portfolio - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Discover our high-performance utility scale solar parks located across India.',
        ];
    }
}; ?>

<div>
<!-- Page Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Utility Scale Â· Open Access Â· High PR</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Solar Parks <em>Portfolio</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Explore our landmark commissioned utility-scale and open-access solar power plants delivering multi-megawatt generation across India.
        </p>
    </div>
</section>

@php
$solarParkImages = [
    'portfolio/solar-park-1.jpg',
    'portfolio/solar-park-2.jpg',
    'portfolio/solar-park-3.jpg',
    'about-solar-farm.jpg',
    'solar_park_portfolio_banner.png',
    'hero/3_Solarpark.jpg',
    'hero/4_SolarPark-banner.jpg',
    'solar_park_banner.png',
];

$solarParks = [
    [
        'title' => 'ARMEE',
        'location' => 'Dhule, Maharashtra',
        'capacity' => '4.00',
        'unit' => 'MWh',
        'logo' => 'armee.png',
        'image' => 'portfolio/solar-park-1.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'VIKRAN',
        'location' => 'Solapur, Maharashtra',
        'capacity' => '10.00',
        'unit' => 'MWh',
        'logo' => 'vikran.png',
        'image' => 'portfolio/solar-park-2.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'JMR',
        'location' => 'Kolhapur, Maharashtra',
        'capacity' => '2.50',
        'unit' => 'MWh',
        'logo' => 'jmr.png',
        'image' => 'portfolio/solar-park-3.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'MUNGI',
        'location' => 'Chakan MIDC, Pune',
        'capacity' => '5.00',
        'unit' => 'MWh',
        'logo' => 'mungi.png',
        'image' => 'hero/3_Solarpark.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'EPIC',
        'location' => 'Satara, Maharashtra',
        'capacity' => '3.00',
        'unit' => 'MWh',
        'logo' => 'epic.png',
        'image' => 'hero/4_SolarPark-banner.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'TRENT',
        'location' => 'Pune / Mumbai, Maharashtra',
        'capacity' => '6.50',
        'unit' => 'MWh',
        'logo' => 'trent.png',
        'image' => 'solar_park_portfolio_banner.png',
        'type' => 'Open Access',
    ],
    [
        'title' => 'MENON PISTONS',
        'location' => 'Shiroli MIDC, Kolhapur',
        'capacity' => '4.00',
        'unit' => 'MWh',
        'logo' => 'menon-pistons.jpg',
        'image' => 'portfolio/solar-park-1.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'SANSTAR',
        'location' => 'Shirpur, Dhule',
        'capacity' => '3.50',
        'unit' => 'MWh',
        'logo' => 'sanstar.jpg',
        'image' => 'portfolio/solar-park-2.jpg',
        'type' => 'Open Access',
    ],
    [
        'title' => 'MENON PISTONS & RINGS',
        'location' => 'Toap Sambhapur',
        'capacity' => '3.00',
        'unit' => 'MWh',
        'logo' => 'menon-pistons-and-rings.jpg',
        'image' => 'portfolio/solar-park-3.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'CASTCO',
        'location' => 'Toap Sambhapur',
        'capacity' => '2.80',
        'unit' => 'MWh',
        'logo' => 'castco.jpg',
        'image' => 'hero/3_Solarpark.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'KASTURI FOUNDRY',
        'location' => 'Kagal MIDC',
        'capacity' => '2.80',
        'unit' => 'MWh',
        'logo' => 'kasturi-foundry.jpg',
        'image' => 'solar_park_portfolio_banner.png',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'WESTERN COAL INDIA',
        'location' => 'Chhindwara, MP',
        'capacity' => '21.00',
        'unit' => 'MWh',
        'logo' => 'western-coal-india.jpg',
        'image' => 'portfolio/solar-park-1.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'PRECISION CAMSHAFT',
        'location' => 'Solapur MIDC',
        'capacity' => '15.00',
        'unit' => 'MWh',
        'logo' => 'precision-camshaft-limited.jpg',
        'image' => 'portfolio/solar-park-2.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'MAYURA STEELS',
        'location' => 'Shiroli MIDC, Kolhapur',
        'capacity' => '1.50',
        'unit' => 'MWh',
        'logo' => 'mayura-steels-private-limited.jpg',
        'image' => 'portfolio/solar-park-3.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'KIE ENGINEERING',
        'location' => 'Solapur',
        'capacity' => '1.50',
        'unit' => 'MWh',
        'logo' => 'kie-engineering.jpg',
        'image' => 'hero/4_SolarPark-banner.jpg',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'SEINUMERO NIRMAN',
        'location' => 'Khed Shivapur, Pune',
        'capacity' => '5.00',
        'unit' => 'MWh',
        'logo' => 'seinumero-nirman-private-limited.jpg',
        'image' => 'solar_park_banner.png',
        'type' => 'Utility Scale',
    ],
    [
        'title' => 'FINOLEX PLASSON',
        'location' => 'Urse, Pune',
        'capacity' => '4.50',
        'unit' => 'MWh',
        'logo' => 'finolex-plasson.jpg',
        'image' => 'about-solar-farm.jpg',
        'type' => 'Open Access',
    ],
];

$solarParkPreloadImages = [];
foreach ($solarParks as $project) {
    $solarParkPreloadImages[] = asset('images/' . $project['image']);
    $solarParkPreloadImages[] = asset('images/clients/' . $project['logo']);
}
$solarParkPreloadImages = array_values(array_unique($solarParkPreloadImages));
@endphp

@push('preload')
    <link rel="preload" as="image" href="{{ asset('images/' . $solarParks[0]['image']) }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/clients/' . $solarParks[0]['logo']) }}">
    <script>
        (function() {
            var parkImages = @json($solarParkPreloadImages);
            parkImages.forEach(function(src) {
                var img = new Image();
                img.decoding = 'async';
                img.src = src;
            });
        })();
    </script>
@endpush

<!-- Main Content Section -->
<section class="light" style="background: var(--paper);" x-data="{ activeFilter: 'all' }">
    <div class="wrap">
        <div class="section-head reveal" style="text-align: center; max-width: 760px; margin: 0 auto 36px;">
            <p class="eyebrow" style="justify-content: center;">Proven Generation Metrics</p>
            <h2>Commissioned Utility &amp; Open Access Solar Parks</h2>
            <p>High-voltage evacuation, open access wheeling, Tier-1 inverters, and continuous SCADA diagnostics.</p>

            <!-- Category Filter Tabs -->
            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 24px; flex-wrap: wrap;">
                <button type="button"
                    @click="activeFilter = 'all'"
                    style="padding: 8px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="activeFilter === 'all' ? 'background: var(--deep); color: var(--white); border: 1px solid var(--deep);' : 'background: var(--white); color: var(--deep); border: 1px solid var(--line-light);'">
                    All Projects ({{ count($solarParks) }})
                </button>
                <button type="button"
                    @click="activeFilter = 'Open Access'"
                    style="padding: 8px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="activeFilter === 'Open Access' ? 'background: var(--copper); color: var(--white); border: 1px solid var(--copper);' : 'background: var(--white); color: var(--deep); border: 1px solid var(--line-light);'">
                    Open Access Solar ({{ count(array_filter($solarParks, fn($p) => ($p['type'] ?? '') === 'Open Access')) }})
                </button>
                <button type="button"
                    @click="activeFilter = 'Utility Scale'"
                    style="padding: 8px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="activeFilter === 'Utility Scale' ? 'background: var(--deep); color: var(--white); border: 1px solid var(--deep);' : 'background: var(--white); color: var(--deep); border: 1px solid var(--line-light);'">
                    Utility Scale Parks ({{ count(array_filter($solarParks, fn($p) => ($p['type'] ?? '') === 'Utility Scale')) }})
                </button>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="portfolio-grid">
            @foreach($solarParks as $project)
                <div class="portfolio-card reveal" x-show="activeFilter === 'all' || activeFilter === '{{ $project['type'] }}'" x-transition>
                    <div class="portfolio-image-wrap">
                        <img src="{{ asset('images/' . $project['image']) }}" alt="{{ $project['title'] }}" loading="eager" decoding="async" onerror="this.src='{{ asset('images/about-solar-farm.jpg') }}'">
                        <span style="position: absolute; top: 12px; right: 12px; font-family: var(--font-mono); font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px; background: rgba(10, 22, 20, 0.85); backdrop-filter: blur(6px); color: {{ ($project['type'] ?? '') === 'Open Access' ? 'var(--amber-soft)' : '#86efac' }}; border: 1px solid rgba(255,255,255,0.18); letter-spacing: 0.04em;">
                            {{ $project['type'] ?? 'Utility Scale' }}
                        </span>
                    </div>
                    <div class="portfolio-body">
                        <div class="portfolio-title-row">
                            <div class="portfolio-client-logo">
                                <img src="{{ asset('images/clients/' . $project['logo']) }}" alt="{{ $project['title'] }} Logo" onerror="this.src='{{ asset('images/Logo.svg') }}'" loading="eager" decoding="async">
                            </div>
                            <h4>{{ $project['title'] }}</h4>
                        </div>
                        <div class="portfolio-location">
                            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $project['location'] }}
                        </div>
                        <div class="portfolio-meta">
                            <span class="label">Capacity</span>
                            <span class="val">{{ $project['capacity'] }} <small>{{ $project['unit'] }}</small></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Bottom CTA -->
        <div class="cta-banner reveal" style="margin-top: 60px;">
            <div class="cta-banner-content">
                <h3>Build your high-yield solar park.</h3>
                <p>Consult with our utility EPC team for site survey, DISCOM evacuation, and group-captive structuring.</p>
            </div>
            <div class="cta-banner-actions">
                <span class="cta-phone-label">Call Our Experts</span>
                <a href="tel:+919404366896" class="cta-phone-link">+91 9404 366 896</a>
                <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="margin-top: 6px;">
                    Book Consultation
                </x-guest.button>
            </div>
        </div>
    </div>
</section>
</div>
