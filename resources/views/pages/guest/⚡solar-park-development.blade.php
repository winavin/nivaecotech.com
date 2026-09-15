<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Solar Park Development - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => '',
        ];
    }
}; ?>

<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Utility Scale Â· Open Access Â· Group Captive</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Utility Scale Solar Parks <em>Development</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            We craft high-yield, vast solar parks that elevate clean energy generation and ensure multi-decade tariff savings for Indian enterprises.
        </p>
    </div>
</section>

<!-- Main Content Section -->
<section class="light" style="background: var(--paper);">
    <div class="wrap">
        <div style="display: grid; grid-template-columns: 1fr; gap: 40px;" class="lg-grid-layout">
            <style>
                @media (min-width: 992px) {
                    .lg-grid-layout { grid-template-columns: 1.8fr 1fr !important; }
                }
            </style>
            <!-- Left Main Column -->
            <div class="reveal">
                <div class="section-head" style="margin-bottom: 24px;">
                    <p class="eyebrow">Offsite Renewable Sourcing</p>
                    <h2>India's trusted utility solar park developer.</h2>
                </div>

                <div style="color: rgba(10,22,20,0.8); font-size: 15.5px; line-height: 1.7; display: flex; flex-direction: column; gap: 18px;">
                    <p>
                        Today's industrial landscape is marked by a resounding commitment to clean energy sourcing, with a particular emphasis on global initiatives like RE100. While rooftop solar provides an excellent starting point, many high-power enterprises are constrained by limited roof area, requiring large offsite power plants capable of fulfilling 100% of their energy load.
                    </p>

                    <p>
                        <strong>Enter grid-connected Open Access solar power.</strong> By delivering high-voltage clean electricity straight through the state transmission grid, businesses achieve massive tariff reductions while securing price stability for the next 25 years.
                    </p>

                    <!-- Quote Box -->
                    <div style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 20px 24px; margin: 12px 0; box-shadow: 0 4px 14px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                        <p style="margin: 0; font-style: italic; color: var(--deep); font-weight: 500;">
                            â€œFor businesses, open access solar achieves a dual-fold victory: significant reduction in operational power bills alongside verifiable strides toward RE100 zero-carbon compliance.â€
                        </p>
                    </div>

                    <p>
                        From land identification, topographic surveys, and geotechnical tests to DISCOM connectivity approvals, HT switchyard construction, and central inverter installationâ€”Niva Ecotech manages the complete lifecycle with total accountability.
                    </p>
                </div>

                <!-- CTAs -->
                <div style="margin-top: 36px; display: flex; gap: 14px; flex-wrap: wrap;">
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">
                        Request a Consultation &rarr;
                    </x-guest.button>
                    <x-guest.button :href="route('guest.portfolio.solar-parks')" variant="secondary">
                        Explore Solar Parks Portfolio
                    </x-guest.button>
                </div>
            </div>

            <!-- Right Sidebar Rail -->
            <div class="reveal" style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Highlights Card -->
                <div style="background: var(--deep); color: var(--white); border-radius: 16px; padding: 28px; border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -16px rgba(0,0,0,0.3); position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(238,117,50,0.25), transparent 70%); pointer-events: none;"></div>
                    <span style="font-family: var(--font-mono); font-size: 38px; font-weight: 700; color: var(--amber-soft); display: block; line-height: 1;">200+ <span style="font-size: 20px;">MW</span></span>
                    <h3 style="font-size: 18px; margin: 8px 0 14px; color: var(--white);">Track Record Delivered</h3>
                    <p style="font-size: 13.5px; line-height: 1.6; color: rgba(247,245,238,0.75); margin-bottom: 20px;">
                        Niva Ecotech brings 9+ years of engineering rigor, Tier-1 procurement standards, and zero-compromise execution to utility-scale ground-mounted projects.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft);">
                        <span>âœ“ Land &amp; HT Evacuation Approvals</span>
                        <span>âœ“ CEIG &amp; DISCOM Synchronization</span>
                        <span>âœ“ Dedicated SCADA Monitoring</span>
                    </div>
                </div>

                <!-- Fast Contact Banner -->
                <div class="cta-banner" style="padding: 26px; flex-direction: column; align-items: flex-start; gap: 16px;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Need Project Sizing?</h4>
                        <p style="font-size: 13px; color: rgba(247,245,238,0.8); margin: 0;">Speak directly with our solar park engineering team.</p>
                    </div>
                    <a href="tel:+919404366896" class="cta-phone-link" style="font-size: 20px;">+91 9404 366 896</a>
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="width: 100%; justify-content: center;">
                        Book Site Assessment
                    </x-guest.button>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
