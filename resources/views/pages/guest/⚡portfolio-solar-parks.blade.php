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
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Utility Scale · Open Access · High PR</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Solar Parks <em>Portfolio</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Explore our landmark commissioned utility-scale and open-access solar power plants delivering multi-megawatt generation across India.
        </p>
    </div>
</section>

@php
$dbParks = \App\Models\Project::solarParks()->published()->ordered()->get();
$solarParks = $dbParks->map(function ($p) {
    return [
        'id' => $p->id,
        'title' => $p->name,
        'location' => $p->location,
        'capacity' => $p->capacity_display ? explode(' ', $p->capacity_display)[0] : number_format($p->capacity_kwp / 1000, 2),
        'unit' => $p->unit ?? 'MWh',
        'logo_url' => $p->logo_url,
        'image_url' => $p->featured_image_url,
        'type' => $p->execution_type ?? 'Utility Scale',
        'media' => $p->getFirstMedia('images'),
    ];
})->toArray();

$solarParkPreloadImages = [];
foreach ($solarParks as $project) {
    $solarParkPreloadImages[] = $project['image_url'];
    if (!empty($project['logo_url'])) {
        $solarParkPreloadImages[] = $project['logo_url'];
    }
}
$solarParkPreloadImages = array_values(array_unique(array_filter($solarParkPreloadImages)));
@endphp

@push('preload')
    @if(!empty($solarParks))
        <link rel="preload" as="image" href="{{ $solarParks[0]['image_url'] }}" fetchpriority="high">
        @if(!empty($solarParks[0]['logo_url']))
            <link rel="preload" as="image" href="{{ $solarParks[0]['logo_url'] }}">
        @endif
    @endif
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
                        @if(!empty($project['media']))
                            {{ $project['media']->img()->attributes(['alt' => $project['title'], 'loading' => 'eager', 'decoding' => 'async']) }}
                        @else
                            <img src="{{ $project['image_url'] }}" alt="{{ $project['title'] }}" loading="eager" decoding="async" onerror="this.src='{{ asset('images/about-solar-farm.jpg') }}'">
                        @endif
                        <span style="position: absolute; top: 12px; right: 12px; font-family: var(--font-mono); font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px; background: rgba(10, 22, 20, 0.85); backdrop-filter: blur(6px); color: {{ ($project['type'] ?? '') === 'Open Access' ? 'var(--amber-soft)' : '#86efac' }}; border: 1px solid rgba(255,255,255,0.18); letter-spacing: 0.04em;">
                            {{ $project['type'] ?? 'Utility Scale' }}
                        </span>
                    </div>
                    <div class="portfolio-body">
                        <div class="portfolio-title-row">
                            <div class="portfolio-client-logo">
                                <img src="{{ $project['logo_url'] ?? asset('images/Logo.svg') }}" alt="{{ $project['title'] }} Logo" onerror="this.src='{{ asset('images/Logo.svg') }}'" loading="eager" decoding="async">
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
