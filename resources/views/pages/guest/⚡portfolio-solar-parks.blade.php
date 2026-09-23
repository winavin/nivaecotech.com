<?php

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Solar Parks Portfolio - Niva Ecotech')] class extends Component {
    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function solarParks(): Collection
    {
        return Project::with(['media', 'clientBusiness.media'])->solarParks()->published()->ordered()->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function preloadImages(): array
    {
        if ($this->solarParks->isEmpty()) {
            return [asset('images/portfolio/solar-park-1.jpg')];
        }

        $images = [];
        foreach ($this->solarParks as $project) {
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
            'description' => 'Discover our high-performance utility scale solar parks located across India.',
        ];
    }
}; ?>

<div>
<!-- Page Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Utility Scale &middot; Open Access &middot; High PR</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Solar Parks <em>Portfolio</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Explore our landmark commissioned utility-scale and open-access solar power plants delivering multi-megawatt generation across India.
        </p>
    </div>
</section>

@push('preload')
    <link rel="preload" as="image" href="{{ $this->solarParks->isNotEmpty() ? $this->solarParks[0]->featured_image_url : asset('images/portfolio/solar-park-1.jpg') }}" fetchpriority="high">
    @if($this->solarParks->isNotEmpty() && !empty($this->solarParks[0]->logo_url))
        <link rel="preload" as="image" href="{{ $this->solarParks[0]->logo_url }}">
    @endif
    <script>
        (function() {
            var parkImages = @json($this->preloadImages);
            parkImages.forEach(function(src) {
                var img = new Image();
                img.decoding = 'async';
                img.src = src;
            });
        })();
    </script>
@endpush

@push('styles')
    <style>
        .portfolio-filter-group {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 28px;
            flex-wrap: wrap;
        }
        .portfolio-filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 24px;
            border-radius: 9999px;
            border: 1.5px solid rgba(14, 38, 35, 0.16);
            background: var(--white);
            color: var(--deep);
            font-family: var(--font-display, 'Space Grotesk', sans-serif);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 5px rgba(10, 22, 20, 0.04);
            user-select: none;
            line-height: 1.4;
            white-space: nowrap;
        }
        .portfolio-filter-btn:hover:not(.active) {
            border-color: var(--amber);
            color: var(--copper);
            background: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(238, 117, 50, 0.14);
        }
        .portfolio-filter-btn.active {
            background: var(--deep);
            color: var(--white);
            border-color: var(--deep);
            box-shadow: 0 4px 14px rgba(14, 38, 35, 0.25);
            cursor: default;
        }
        .portfolio-filter-btn .filter-count {
            font-family: var(--font-mono, monospace);
            font-size: 11.5px;
            font-weight: 600;
            opacity: 0.85;
        }
        .portfolio-filter-btn.active .filter-count {
            color: var(--amber-soft);
            opacity: 1;
        }
        @media (max-width: 640px) {
            .portfolio-filter-group {
                gap: 10px;
                margin-top: 20px;
            }
            .portfolio-filter-btn {
                padding: 7px 18px;
                font-size: 11.5px;
            }
        }
    </style>
@endpush

<!-- Main Content Section -->
<section class="light" style="background: var(--paper);" x-data="{ activeFilter: 'all' }">
    <div class="wrap">
        <div class="section-head reveal" style="text-align: center; max-width: 760px; margin: 0 auto 36px;">
            <p class="eyebrow" style="justify-content: center;">Proven Generation Metrics</p>
            <h2>Commissioned Utility &amp; Open Access Solar Parks</h2>
            <p>High-voltage evacuation, open access wheeling, Tier-1 inverters, and continuous SCADA diagnostics.</p>

            <!-- Category Filter Tabs -->
            <div class="portfolio-filter-group">
                <button type="button"
                    @click="activeFilter = 'all'"
                    class="portfolio-filter-btn"
                    :class="{ 'active': activeFilter === 'all' }"
                    aria-label="Filter all projects">
                    <span>All Projects</span>
                    <span class="filter-count">({{ $this->solarParks->count() }})</span>
                </button>
                <button type="button"
                    @click="activeFilter = 'Open Access'"
                    class="portfolio-filter-btn"
                    :class="{ 'active': activeFilter === 'Open Access' }"
                    aria-label="Filter open access solar projects">
                    <span>Open Access Solar</span>
                    <span class="filter-count">({{ $this->solarParks->where('execution_type', 'Open Access')->count() }})</span>
                </button>
                <button type="button"
                    @click="activeFilter = 'Utility Scale'"
                    class="portfolio-filter-btn"
                    :class="{ 'active': activeFilter === 'Utility Scale' }"
                    aria-label="Filter utility scale parks">
                    <span>Utility Scale Parks</span>
                    <span class="filter-count">({{ $this->solarParks->where('execution_type', 'Utility Scale')->count() }})</span>
                </button>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="portfolio-grid">
            @foreach($this->solarParks as $project)
                <livewire:project-card
                    :key="'park-'.$project->id"
                    :project="$project"
                    :show-badge="true"
                    class="reveal"
                    x-show="activeFilter === 'all' || activeFilter === '{{ $project->execution_type ?? 'Utility Scale' }}'"
                    x-transition
                />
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
