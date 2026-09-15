<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Fund Raising - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Solar Project Fund Raising Services by Niva Ecotech. Specialized financial solutions to propel solar projects towards successful implementation.',
        ];
    }
}; ?>

<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Project Financing Â· Debt Syndication Â· Equity Structuring</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Solar Project <em>Fund Raising</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Specialized corporate financing advisory and capital syndication structured to bring utility solar and large C&amp;I projects to full financial close.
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
                    <p class="eyebrow">Strategic Capital Structuring</p>
                    <h2>Elevating clean energy initiatives with smart financing.</h2>
                </div>

                <div style="color: rgba(10,22,20,0.8); font-size: 15.5px; line-height: 1.7; display: flex; flex-direction: column; gap: 18px;">
                    <p>
                        In the fast-moving renewable energy landscape, access to flexible, low-cost capital is the catalyst for project velocity. Niva Ecotech serves as a corporate finance and debt advisory partner for solar asset developers, C&amp;I power consumers, and ESG-focused institutional investors across India.
                    </p>

                    <h3 style="font-size: 18px; font-weight: 700; color: var(--ink); margin-top: 8px;">A Trusted Partner in Solar Capital Arrangement</h3>
                    <p>
                        We assist project developers in navigating the intricate requirements of green financing banks, NBFCs, and private equity funds. Our deep techno-commercial modeling ensures bankable DPRs (Detailed Project Reports), predictable Cash Flow Waterfall projections, and optimized Debt Service Coverage Ratios (DSCR).
                    </p>

                    <!-- Quote Box -->
                    <div style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 20px 24px; margin: 12px 0; box-shadow: 0 4px 14px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                        <p style="margin: 0; font-style: italic; color: var(--deep); font-weight: 500;">
                            â€œOur tailored funding strategies bridge the gap between engineering feasibility and institutional capital readiness, turning blueprints into operating solar assets.â€
                        </p>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 700; color: var(--ink); margin-top: 8px;">Tailored Debt &amp; Equity Formats</h3>
                    <p>
                        Whether your project requires non-recourse project debt, mezzanine financing, group-captive equity syndication, or OPEX/PPA structuring, Niva Ecotech engineers the optimal capital stack to minimize weighted average cost of capital (WACC).
                    </p>
                </div>

                <!-- CTAs -->
                <div style="margin-top: 36px; display: flex; gap: 14px; flex-wrap: wrap;">
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">
                        Discuss Project Financing &rarr;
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
                    <span style="font-family: var(--font-mono); font-size: 38px; font-weight: 700; color: var(--amber-soft); display: block; line-height: 1;">100%</span>
                    <h3 style="font-size: 18px; margin: 8px 0 14px; color: var(--white);">Bankable Advisory</h3>
                    <p style="font-size: 13.5px; line-height: 1.6; color: rgba(247,245,238,0.75); margin-bottom: 20px;">
                        End-to-end DPR validation, PPA contract modeling, and financial institutional liaison for fast-track sanctions.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft);">
                        <span>âœ“ Techno-Commercial Feasibility Studies</span>
                        <span>âœ“ Tier-1 Bank &amp; NBFC Syndication</span>
                        <span>âœ“ Group-Captive SPV Structuring</span>
                    </div>
                </div>

                <!-- Fast Contact Banner -->
                <div class="cta-banner" style="padding: 26px; flex-direction: column; align-items: flex-start; gap: 16px;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Looking for Debt or Equity?</h4>
                        <p style="font-size: 13px; color: rgba(247,245,238,0.8); margin: 0;">Let's review your project financial viability.</p>
                    </div>
                    <a href="tel:+919404366896" class="cta-phone-link" style="font-size: 20px;">+91 9404 366 896</a>
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="width: 100%; justify-content: center;">
                        Schedule Financial Review
                    </x-guest.button>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
