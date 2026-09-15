<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Project Consulting - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Solar Project Consulting Services by Niva Ecotech. Expert guidance for informed decision-making, risk mitigation, and maximizing ROI for your solar farm investment.',
        ];
    }
}; ?>

<div>
<!-- Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Regulatory Advisory Â· Feasibility Â· DISCOM Liaison</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Solar Project <em>Consulting</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Strategic techno-regulatory advisory and risk mitigation to de-risk your solar investments and unlock maximum long-term return on capital.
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
                    <p class="eyebrow">End-to-End Advisory Roadmap</p>
                    <h2>Your trusted solar engineering consultants.</h2>
                </div>

                <div style="color: rgba(10,22,20,0.8); font-size: 15.5px; line-height: 1.7; display: flex; flex-direction: column; gap: 18px;">
                    <p>
                        Embarking on a utility-scale solar park or multi-site C&amp;I rooftop rollout involves multifaceted considerations: solar irradiance modeling, land titling, grid connectivity permissions, HT evacuation feasibility, and state tariff regulations.
                    </p>

                    <h3 style="font-size: 18px; font-weight: 700; color: var(--ink); margin-top: 8px;">Informed Decision-Making &amp; Risk Mitigation</h3>
                    <p>
                        Seasoned consultants provide the clarity required to avoid costly execution bottlenecks. By conducting thorough drone-assisted topographic surveys and PVSyst yield simulations, we optimize layout geometry, select optimal inverter architectures, and guarantee compliance with state DISCOM norms.
                    </p>

                    <!-- Quote Box -->
                    <div style="background: var(--white); border-left: 4px solid var(--amber); border-radius: 0 12px 12px 0; padding: 20px 24px; margin: 12px 0; box-shadow: 0 4px 14px -4px rgba(10,22,20,0.06); border-top: 1px solid var(--line-light); border-right: 1px solid var(--line-light); border-bottom: 1px solid var(--line-light);">
                        <p style="margin: 0; font-style: italic; color: var(--deep); font-weight: 500;">
                            â€œThe true purpose of expert consulting is eliminating operational uncertainty and protecting your capital yield before a single pillar is mounted.â€
                        </p>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 700; color: var(--ink); margin-top: 8px;">Regulatory Compliance &amp; DISCOM Approvals</h3>
                    <p>
                        With deep familiarity across MERC / CERC regulations, open access banking norms, and CEIG statutory inspection requirements, our team fast-tracks statutory clearance timelines, moving projects from inception to synchronization smoothly.
                    </p>
                </div>

                <!-- CTAs -->
                <div style="margin-top: 36px; display: flex; gap: 14px; flex-wrap: wrap;">
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">
                        Request a Feasibility Study &rarr;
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
                    <span style="font-family: var(--font-mono); font-size: 38px; font-weight: 700; color: var(--amber-soft); display: block; line-height: 1;">40+</span>
                    <h3 style="font-size: 18px; margin: 8px 0 14px; color: var(--white);">Projects Consulted</h3>
                    <p style="font-size: 13.5px; line-height: 1.6; color: rgba(247,245,238,0.75); margin-bottom: 20px;">
                        Providing actionable technical insights and risk governance for commercial solar investments across Western India.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; font-family: var(--font-mono); color: var(--amber-soft);">
                        <span>âœ“ PVSyst Energy Yield Simulation</span>
                        <span>âœ“ Grid Interconnection Studies</span>
                        <span>âœ“ Detailed Project Reports (DPR)</span>
                    </div>
                </div>

                <!-- Fast Contact Banner -->
                <div class="cta-banner" style="padding: 26px; flex-direction: column; align-items: flex-start; gap: 16px;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Planning a Solar Project?</h4>
                        <p style="font-size: 13px; color: rgba(247,245,238,0.8); margin: 0;">Get independent engineering advisory from our experts.</p>
                    </div>
                    <a href="tel:+919404366896" class="cta-phone-link" style="font-size: 20px;">+91 9404 366 896</a>
                    <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary" style="width: 100%; justify-content: center;">
                        Contact Advisory Team
                    </x-guest.button>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
