<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="hero" id="home">
  <div class="panel-grid"></div>
  <div class="wrap hero-inner">
    <div>
      <p class="eyebrow" style="color:var(--amber-soft);">Solar EPC &middot; Utility Scale &middot; Rooftop &middot; Open Access</p>
      <h1>Engineering Solar. <em>Sustaining Impact.</em></h1>
      <p class="lede">Reliable solutions across utility-scale and rooftop solar systems. Partnering with industries, developers and institutions across India to plan, build and operate solar assets that perform for decades.</p>
      <div class="hero-ctas">
        <x-guest.button :href="route('guest.contact')" wire:navigate variant="primary">Get Started</x-guest.button>
        <x-guest.button href="#about" variant="secondary">Learn More</x-guest.button>
      </div>
    </div>
    <div class="meter">
      <svg class="meter-svg" viewBox="0 0 720 180" xmlns="http://www.w3.org/2000/svg">
        <path class="flow-path" d="M40,90 C140,90 150,20 250,20 S 370,90 470,90 S 580,20 680,20" fill="none" stroke="rgba(240,169,59,0.35)" stroke-width="1.5" stroke-dasharray="2 6"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:1.2s;"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:2.4s;"/>
        <g>
          <circle cx="40" cy="90" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="40" y="94" text-anchor="middle" font-size="14" fill="#F0A93B">&#9728;</text>
          <text x="40" y="122" text-anchor="middle" class="meter-label">Sun</text>
        </g>
        <g>
          <rect x="238" y="8" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="250" y="52" text-anchor="middle" class="meter-label">Array</text>
        </g>
        <g>
          <rect x="458" y="78" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="470" y="122" text-anchor="middle" class="meter-label">BESS</text>
        </g>
        <g>
          <circle cx="680" cy="20" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="680" y="24" text-anchor="middle" font-size="11" fill="#F0A93B">GRID</text>
          <text x="680" y="52" text-anchor="middle" class="meter-label">Export</text>
        </g>
        <text x="360" y="165" text-anchor="middle" class="meter-value">Live generation flow &mdash; site to grid</text>
      </svg>
    </div>
  </div>
</section>
