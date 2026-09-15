<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Operations & Maintenance - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Solar Operations and Maintenance (O&M) Services by Niva Ecotech. Optimizing Longevity and Performance through expert solar project maintenance.',
        ];
    }
}; ?>

<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Asset Management Â· 24/7 Monitoring Â· Peak PR</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Operations &amp; <em>Maintenance</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Protect solar asset longevity, ensure 99%+ uptime, and maximize cumulative kilowatt-hour generation with dedicated engineering stewardship.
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
                    <p class="eyebrow">Preventive &amp; Corrective Care</p>
                    <h2>India's trusted solar maintenance service provider.</h2>
                </div>

                <div style="color: rgba(10,22,20,0.8); font-size: 15.5px; line-height: 1.7; display: flex; flex-direction: column; gap: 18px;">
                    <p>
                        In the realm of solar energy, commissioning marks only the initial step. Over a 25-year operational lifecycle, consistent solar yield depends directly on rapid fault detection, string-level diagnostics, module robotic cleaning, and thermal imaging audits.
                    </p>

                    <p>
                        Niva Ecotech delivers comprehensive end-to-end O&amp;M contracts for utility-scale ground mount parks and rooftop installations alike. Our remote SCADA centers track daily generation, Performance Ratio (PR), and inverter efficiency in real-time.
                    </p>

                    <!-- Quote Box -->
                    <div style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 20px 24px; margin: 12px 0; box-shadow: 0 4px 14px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                        <p style="margin: 0; font-style: italic; color: var(--deep); font-weight: 500;">
                            â€œProactive O&amp;M is the difference between an underperforming asset and an investment that consistently outpaces its financial yield forecasts.â€
                        </p>
                    </div>

                    <p>
                        Our on-site field technicians handle preventive switchgear servicing, transformer oil filtration, infrared thermography for hotspot elimination, vegetation control, and warranty claims management directly with original component manufacturers.
                    </p>
                </div>

                <!-- CTAs -->
                <div style="margin-top: 36px; display: flex; gap: 14px; flex-wrap: wrap;">
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">
                        Request an O&amp;M Proposal &rarr;
                    </x-guest.button>
                    <x-guest.button :href="route('home') . '#work'" variant="secondary">
                        View All Core Solutions
                    </x-guest.button>
                </div>
            </div>

            <!-- Right Sidebar Rail -->
            <div class="reveal" style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Highlights Card -->
                <div style="background: var(--deep); color: var(--white); border-radius: 16px; padding: 28px; border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -16px rgba(0,0,0,0.3); position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(238,117,50,0.25), transparent 70%); pointer-events: none;"></div>
                    <span style="font-family: var(--font-mono); font-size: 38px; font-weight: 700; color: var(--amber-soft); display: block; line-height: 1;">99.4%</span>
                    <h3 style="font-size: 18px; margin: 8px 0 14px; color: var(--white);">Average Plant Uptime</h3>
                    <p style="font-size: 13.5px; line-height: 1.6; color: rgba(247,245,238,0.75); margin-bottom: 20px;">
                        Guaranteed service-level agreements (SLAs) with immediate emergency breakdown dispatch and preventive health monitoring.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft);">
                        <span>âœ“ Automated Module Wash Cycles</span>
                        <span>âœ“ String-Level Inverter SCADA</span>
                        <span>âœ“ Annual HT / LT CEIG Testing</span>
                    </div>
                </div>

                <!-- Fast Contact Banner -->
                <div class="cta-banner" style="padding: 26px; flex-direction: column; align-items: flex-start; gap: 16px;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Need a Plant Health Check?</h4>
                        <p style="font-size: 13px; color: rgba(247,245,238,0.8); margin: 0;">Get a performance diagnostic audit of your existing plant.</p>
                    </div>
                    <a href="tel:+919404366896" class="cta-phone-link" style="font-size: 20px;">+91 9404 366 896</a>
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="width: 100%; justify-content: center;">
                        Contact Maintenance Team
                    </x-guest.button>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
