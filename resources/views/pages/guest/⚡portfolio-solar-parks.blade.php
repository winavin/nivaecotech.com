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
        return Project::with('media')->solarParks()->published()->ordered()->get();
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
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Utility Scale · Open Access · High PR</p>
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
                    All Projects ({{ $this->solarParks->count() }})
                </button>
                <button type="button"
                    @click="activeFilter = 'Open Access'"
                    style="padding: 8px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="activeFilter === 'Open Access' ? 'background: var(--copper); color: var(--white); border: 1px solid var(--copper);' : 'background: var(--white); color: var(--deep); border: 1px solid var(--line-light);'">
                    Open Access Solar ({{ $this->solarParks->where('execution_type', 'Open Access')->count() }})
                </button>
                <button type="button"
                    @click="activeFilter = 'Utility Scale'"
                    style="padding: 8px 18px; border-radius: 9999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s;"
                    :style="activeFilter === 'Utility Scale' ? 'background: var(--deep); color: var(--white); border: 1px solid var(--deep);' : 'background: var(--white); color: var(--deep); border: 1px solid var(--line-light);'">
                    Utility Scale Parks ({{ $this->solarParks->where('execution_type', 'Utility Scale')->count() }})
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
