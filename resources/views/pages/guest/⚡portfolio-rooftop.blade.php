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
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Distributed Solar · C&amp;I · 300+ MW</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Rooftop Solar <em>Installations</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Transforming idle commercial &amp; industrial roof space into high-yield clean electricity generators across India.
        </p>
    </div>
</section>

@php
$dbRooftops = \App\Models\Project::rooftop()->published()->ordered()->get();
$rooftopProjects = $dbRooftops->map(function ($p) {
    return [
        'id' => $p->id,
        'name' => $p->name,
        'location' => $p->location,
        'capacity' => $p->capacity_display ?: ($p->capacity_kwp . ' ' . $p->unit),
        'logo' => $p->logo_url ?? asset('images/Logo.svg'),
        'image' => $p->featured_image_url,
    ];
})->toArray();

$rooftopPreloadImages = [];
foreach ($rooftopProjects as $project) {
    if (!empty($project['image'])) {
        $rooftopPreloadImages[] = $project['image'];
    }
    if (!empty($project['logo'])) {
        $rooftopPreloadImages[] = $project['logo'];
    }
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
        <nav class="guest-pagination" aria-label="Portfolio Pagination" x-show="totalPages > 1">
            <button type="button" class="guest-pagination-nav" :disabled="currentPage === 1"
                @click="currentPage--; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Prev</span>
            </button>

            <template x-for="page in totalPages" :key="page">
                <button type="button"
                    class="guest-pagination-btn"
                    :class="{ 'active': currentPage === page }"
                    @click="currentPage = page; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                    x-text="page">
                </button>
            </template>

            <button type="button" class="guest-pagination-nav" :disabled="currentPage === totalPages"
                @click="currentPage++; document.getElementById('projects-header').scrollIntoView({ behavior: 'smooth', block: 'start' })">
                <span>Next</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </nav>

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

