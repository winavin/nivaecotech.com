<?php

use Livewire\Component;

new class extends Component {}; ?>

<section id="work" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Core Solutions</p>
      <h2>Powering the future with sustainable energy innovations.</h2>
      <p>Comprehensive solar technologies delivered by our dedicated in-house engineering and EPC execution teams.</p>
    </div>
    <div class="profile-grid">
      <!-- 1: Solar Park Development -->
      <div class="profile-card reveal">
        <span class="idx">01 / Utility Scale</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg></div>
        <h3>Solar Park Development</h3>
        <p>Large-scale ground-mounted solar energy installations generating clean electricity from sunlight with long-term grid stability.</p>
        <div class="profile-tags"><span>Utility Scale</span><span>Open Access</span><span>MW-Scale</span></div>
        <a href="{{ route('guest.services.solar-park-development') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 2: Rooftop Solar EPC -->
      <div class="profile-card reveal">
        <span class="idx">02 / Distributed</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
        <h3>Rooftop Solar EPC</h3>
        <p>Design, procurement and construction of rooftop solar installations for commercial, industrial and residential buildings.</p>
        <div class="profile-tags"><span>C&amp;I Rooftops</span><span>Net Metering</span><span>300+ MW</span></div>
        <a href="{{ route('guest.services.rooftop-solar-epc') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 3: Operations & Maintenance -->
      <div class="profile-card reveal">
        <span class="idx">03 / O&amp;M Services</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        <h3>Operations &amp; Maintenance</h3>
        <p>Regular monitoring, preventive care, cleaning and rapid repair of solar installations to optimize longevity and peak output.</p>
        <div class="profile-tags"><span>Preventive Care</span><span>Performance Audit</span><span>Remote SCADA</span></div>
        <a href="{{ route('guest.services.operations-maintenance') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 4: Fund Raising -->
      <div class="profile-card reveal">
        <span class="idx">04 / Financing</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <h3>Fund Raising</h3>
        <p>Specialized corporate financial solutions, debt syndication and equity structuring tailored to propel solar projects toward completion.</p>
        <div class="profile-tags"><span>Project Finance</span><span>Debt Advisory</span><span>ESG Capital</span></div>
        <a href="{{ route('guest.services.fund-raising') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 5: Project Consulting -->
      <div class="profile-card reveal">
        <span class="idx">05 / Advisory</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
        <h3>Project Consulting</h3>
        <p>Expert feasibility assessments, site selection, regulatory compliance, and DISCOM liaison for maximum ROI on solar investments.</p>
        <div class="profile-tags"><span>Feasibility Studies</span><span>DISCOM Liaison</span><span>Risk Mitigation</span></div>
        <a href="{{ route('guest.services.project-consulting') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 6: Open Access & BESS -->
      <div class="profile-card reveal">
        <span class="idx">06 / Clean Grid</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="7" width="16" height="10" rx="1.5"/><path d="M19 10h2v4h-2"/><path d="M8 10l-1.5 3H9L7.5 16"/></svg></div>
        <h3>Open Access &amp; BESS</h3>
        <p>Group-captive solar supply and Battery Energy Storage Systems (BESS) delivering substantial power cost savings for commercial buyers.</p>
        <div class="profile-tags"><span>Group Captive</span><span>BESS Storage</span><span>Peak Shaving</span></div>
        <a href="{{ route('guest.services.solar-park-development') }}" wire:navigate class="profile-link">Learn more &rarr;</a>
      </div>
    </div>
  </div>
</section>
