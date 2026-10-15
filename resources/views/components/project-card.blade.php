<?php

use App\Models\Project;
use Livewire\Component;

new class extends Component
{
    public Project|array $project;

    public bool $showBadge = false;

    public ?string $badge = null;

    public int $autoplayInterval = 3500;

    public string $title = '';

    public string $location = '';

    public string $logoUrl = '';

    public ?string $badgeText = null;

    public string $capacityVal = '';

    public string $capacityUnit = '';

    public array $images = [];

    public bool $hasMultipleImages = false;

    public function mount(
        Project|array $project,
        bool $showBadge = false,
        ?string $badge = null,
        int $autoplayInterval = 3500
    ): void {
        $this->project = $project;
        $this->showBadge = $showBadge;
        $this->badge = $badge;
        $this->autoplayInterval = $autoplayInterval;

        $isModel = $project instanceof Project;

        $this->title = $isModel
            ? $project->name
            : ($project['title'] ?? $project['name'] ?? 'Solar Project');

        $this->location = $isModel
            ? ($project->location ?? '')
            : ($project['location'] ?? '');

        $this->logoUrl = $isModel
            ? ($project->logo_url ?? asset('images/Logo.svg'))
            : ($project['logo_url'] ?? $project['logo'] ?? asset('images/Logo.svg'));

        $this->badgeText = $this->badge;
        if ($this->badgeText === null && $this->showBadge) {
            $this->badgeText = $isModel
                ? ($project->execution_type ?? $project->type_label ?? null)
                : ($project['type'] ?? $project['execution_type'] ?? null);
        }

        $capacityRaw = '';
        if ($isModel) {
            $capacityRaw = $project->formatted_capacity;
        } else {
            $cap = $project['capacity'] ?? '';
            $unit = $project['unit'] ?? '';
            $capacityRaw = trim($cap.' '.$unit);
        }

        $capacityRaw = str_replace(['MWh', 'MWp', 'mwh', 'mwp'], 'MW', $capacityRaw);

        $this->capacityVal = $capacityRaw;
        $this->capacityUnit = '';
        if (preg_match('/^([\d\.,]+)\s*(.*)$/', trim($capacityRaw), $matches)) {
            $this->capacityVal = $matches[1];
            $this->capacityUnit = $matches[2];
        }

        if (in_array(strtolower($this->capacityUnit), ['mwh', 'mwp', 'mw'])) {
            $this->capacityUnit = 'MW';
        }

        if ($isModel) {
            $mediaCollection = $project->getMedia('images');
            if ($mediaCollection->isNotEmpty()) {
                $this->images = $mediaCollection->map(fn ($m) => $m->getUrl())->values()->all();
            } else {
                $this->images = [$project->featured_image_url];
            }
        } else {
            if (! empty($project['images']) && is_array($project['images'])) {
                $this->images = array_values($project['images']);
            } elseif (! empty($project['image_url'])) {
                $this->images = [$project['image_url']];
            } elseif (! empty($project['image'])) {
                $this->images = [$project['image']];
            } else {
                $this->images = [asset('images/about-solar-farm.jpg')];
            }
        }

        if (empty($this->images)) {
            $this->images = [asset('images/about-solar-farm.jpg')];
        }

        $this->hasMultipleImages = count($this->images) > 1;
    }
}; ?>

<div
    {{ $attributes->merge(['class' => 'portfolio-card']) }}
    @if($hasMultipleImages)
        x-data="{
            activeImage: 0,
            totalImages: {{ count($images) }},
            carouselTimer: null,
            carouselInterval: {{ $autoplayInterval }},
            isHovered: false,
            nextImage() {
                if (this.totalImages <= 1) return;
                this.activeImage = (this.activeImage + 1) % this.totalImages;
            },
            prevImage() {
                if (this.totalImages <= 1) return;
                this.activeImage = (this.activeImage - 1 + this.totalImages) % this.totalImages;
            },
            goToImage(idx) {
                this.activeImage = idx;
                this.restartTimer();
            },
            startTimer() {
                if (this.totalImages <= 1) return;
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.stopTimer();
                this.carouselTimer = setInterval(() => {
                    if (!this.isHovered) {
                        this.nextImage();
                    }
                }, this.carouselInterval);
            },
            stopTimer() {
                if (this.carouselTimer) {
                    clearInterval(this.carouselTimer);
                    this.carouselTimer = null;
                }
            },
            pauseCarousel() {
                this.isHovered = true;
            },
            resumeCarousel() {
                this.isHovered = false;
            },
            restartTimer() {
                this.startTimer();
            }
        }"
        x-init="startTimer()"
        x-on:mouseenter="pauseCarousel()"
        x-on:mouseleave="resumeCarousel()"
    @endif
>
    {{-- Top Media Section --}}
    <div class="portfolio-image-wrap">
        @if(!$hasMultipleImages)
            {{-- Single Image View --}}
            <img
                src="{{ $images[0] }}"
                alt="{{ $title }}"
                loading="eager"
                decoding="async"
                onerror="this.src='{{ asset('images/about-solar-farm.jpg') }}'"
            >
        @else
            {{-- Multi-image Autoscrolling Carousel --}}
            <div class="portfolio-carousel-track">
                @foreach($images as $idx => $imgUrl)
                    <div
                        x-show="activeImage === {{ $idx }}"
                        x-transition:enter="transition ease-out duration-700 transform"
                        x-transition:enter-start="opacity-0 translate-x-full"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-transition:leave="transition ease-in duration-700 transform absolute inset-0"
                        x-transition:leave-start="opacity-100 translate-x-0"
                        x-transition:leave-end="opacity-0 -translate-x-full"
                        class="portfolio-carousel-slide"
                        @if($idx > 0) style="display: none;" @endif
                    >
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $title }} - Photo {{ $idx + 1 }}"
                            loading="eager"
                            decoding="async"
                            onerror="this.src='{{ asset('images/about-solar-farm.jpg') }}'"
                        >
                    </div>
                @endforeach
            </div>

            {{-- Manual Navigation Arrows (Appear on Hover) --}}
            <button
                type="button"
                @click.stop="prevImage(); restartTimer()"
                class="portfolio-carousel-arrow portfolio-carousel-prev"
                aria-label="Previous image"
            >
                <svg viewBox="0 0 24 24" width="15" height="15" stroke="currentColor" stroke-width="2.5" fill="none">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button
                type="button"
                @click.stop="nextImage(); restartTimer()"
                class="portfolio-carousel-arrow portfolio-carousel-next"
                aria-label="Next image"
            >
                <svg viewBox="0 0 24 24" width="15" height="15" stroke="currentColor" stroke-width="2.5" fill="none">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>

            {{-- Carousel Indicators / Dots --}}
            <div class="portfolio-carousel-dots">
                @foreach($images as $idx => $imgUrl)
                    <button
                        type="button"
                        @click.stop="goToImage({{ $idx }})"
                        class="portfolio-carousel-dot"
                        :class="{ 'active': activeImage === {{ $idx }} }"
                        aria-label="Slide {{ $idx + 1 }}"
                    ></button>
                @endforeach
            </div>
        @endif

        {{-- Execution Type Badge --}}
        @if(!empty($badgeText))
            <span style="position: absolute; top: 12px; right: 12px; font-family: var(--font-mono); font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px; background: rgba(10, 22, 20, 0.85); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); color: {{ $badgeText === 'Open Access' ? 'var(--amber-soft)' : '#86efac' }}; border: 1px solid rgba(255,255,255,0.18); letter-spacing: 0.04em; z-index: 5;">
                {{ $badgeText }}
            </span>
        @endif
    </div>

    {{-- Bottom Body Section --}}
    <div class="portfolio-body">
        <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $title }} Logo"
                    onerror="this.src='{{ asset('images/Logo.svg') }}'"
                    loading="eager"
                    decoding="async"
                >
            </div>
            <h4>{{ $title }}</h4>
        </div>

        @if(!empty($location))
            <div class="portfolio-location">
                <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $location }}
            </div>
        @endif

        @if(!empty($capacityVal))
            <div class="portfolio-meta">
                <span class="label">Capacity</span>
                <span class="val">
                    {{ $capacityVal }}
                    @if(!empty($capacityUnit))
                        <small>{{ $capacityUnit }}</small>
                    @endif
                </span>
            </div>
        @endif
    </div>
</div>
