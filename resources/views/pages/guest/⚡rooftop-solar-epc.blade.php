<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Rooftop Solar EPC - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Rooftop Solar EPC Solutions by Niva Ecotech. Leveraging Rooftop Space for Efficient Electricity Production in Industries and Residential Societies.',
        ];
    }
}; ?>

<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">C&amp;I Rooftops Â· Net Metering Â· Zero Capex</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Rooftop Solar EPC <em>Solutions</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Transform idle roof surfaces into high-yield clean power generation assets with 30% to 60% immediate electricity bill reduction.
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
                    <p class="eyebrow">Distributed On-Site Energy</p>
                    <h2>India's trusted rooftop solar EPC developer.</h2>
                </div>

                <div style="color: rgba(10,22,20,0.8); font-size: 15.5px; line-height: 1.7; display: flex; flex-direction: column; gap: 18px;">
                    <p>
                        Niva Ecotech has orchestrated the seamless design, engineering, and commissioning of more than <strong>300 MW</strong> of transformative rooftop solar installations for India's leading industrial manufacturing plants, commercial campuses, and institutions.
                    </p>

                    <p>
                        Across manufacturing sheds, warehouses, and corporate headquarters, idle rooftop space represents prime real estate. By engineering customized, lightweight, corrosion-resistant mounting structures, we integrate Tier-1 monocrystalline panels without compromising roof integrity or building warranties.
                    </p>

                    <!-- Quote Box -->
                    <div style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 20px 24px; margin: 12px 0; box-shadow: 0 4px 14px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                        <p style="margin: 0; font-style: italic; color: var(--deep); font-weight: 500;">
                            â€œNiva Ecotech envisions a future where rooftops cease to be dormant expanses, but rather vibrant contributors to corporate profitability and ecological responsibility.â€
                        </p>
                    </div>

                    <p>
                        Our turnkey EPC services include 3D shadow analysis, structural load testing, lightning protection, net-metering approvals with state utilities (MSEDCL/DISCOMs), and remote SCADA monitoring for lifetime generation optimization.
                    </p>
                </div>

                <!-- CTAs -->
                <div style="margin-top: 36px; display: flex; gap: 14px; flex-wrap: wrap;">
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">
                        Request a Rooftop Audit &rarr;
                    </x-guest.button>
                    <x-guest.button :href="route('guest.portfolio.rooftop')" variant="secondary">
                        View Rooftop Portfolio
                    </x-guest.button>
                </div>
            </div>

            <!-- Right Sidebar Rail -->
            <div class="reveal" style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Highlights Card -->
                <div style="background: var(--deep); color: var(--white); border-radius: 16px; padding: 28px; border: 1px solid var(--line-dark); box-shadow: 0 20px 40px -16px rgba(0,0,0,0.3); position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(238,117,50,0.25), transparent 70%); pointer-events: none;"></div>
                    <span style="font-family: var(--font-mono); font-size: 38px; font-weight: 700; color: var(--amber-soft); display: block; line-height: 1;">300+ <span style="font-size: 20px;">MW</span></span>
                    <h3 style="font-size: 18px; margin: 8px 0 14px; color: var(--white);">Rooftop Solar Executed</h3>
                    <p style="font-size: 13.5px; line-height: 1.6; color: rgba(247,245,238,0.75); margin-bottom: 20px;">
                        Helping industrial giants like Menon Pistons, Sanstar, and Precision Camshafts slash grid dependence with bespoke solar arrays.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft);">
                        <span>âœ“ Structural Integrity &amp; Leak-Proof Mounting</span>
                        <span>âœ“ Net Metering &amp; Grid-Tie Permissions</span>
                        <span>âœ“ Rapid Turnaround Construction</span>
                    </div>
                </div>

                <!-- Fast Contact Banner -->
                <div class="cta-banner" style="padding: 26px; flex-direction: column; align-items: flex-start; gap: 16px;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Have Unused Roof Area?</h4>
                        <p style="font-size: 13px; color: rgba(247,245,238,0.8); margin: 0;">Calculate your potential power cost savings today.</p>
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
