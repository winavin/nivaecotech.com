<?php

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Rooftop Solar Portfolio - Niva Ecotech')] class extends Component {
    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function rooftopProjects(): Collection
    {
        return Project::with(['media', 'clientBusiness.media'])->rooftop()->published()->ordered()->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function preloadImages(): array
    {
        if ($this->rooftopProjects->isEmpty()) {
            return [asset('images/rooftop_solar_banner.png')];
        }

        $images = [];
        foreach ($this->rooftopProjects as $project) {
            if (! empty($project->featured_image_url)) {
                $images[] = $project->featured_image_url;
            }
            if (! empty($project->logo_url)) {
                $images[] = $project->logo_url;
            }
        }

        return array_values(array_unique(array_filter($images)));
    }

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

@push('preload')
    <link rel="preload" as="image" href="{{ $this->rooftopProjects->isNotEmpty() ? $this->rooftopProjects[0]->featured_image_url : asset('images/rooftop_solar_banner.png') }}" fetchpriority="high">
    @if($this->rooftopProjects->isNotEmpty() && !empty($this->rooftopProjects[0]->logo_url))
        <link rel="preload" as="image" href="{{ $this->rooftopProjects[0]->logo_url }}">
    @endif
    <script>
        (function() {
            var rooftopImgs = @json($this->preloadImages);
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
            @foreach($this->rooftopProjects as $index => $project)
                <livewire:project-card
                    :key="'rooftop-'.$project->id"
                    :project="$project"
                    class="reveal in"
                    x-show="Math.floor({{ $index }} / itemsPerPage) + 1 === currentPage"
                    :style="$index >= 12 ? 'display: none;' : ''"
                />
            @endforeach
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
                        currentPage: 1,
                        itemsPerPage: 12,
                        totalProjects: {{ $this->rooftopProjects->count() }},

                        get totalPages() {
                            return Math.ceil(this.totalProjects / this.itemsPerPage);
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

