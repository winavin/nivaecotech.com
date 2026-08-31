@extends('layouts.guest')

@section('title', 'Niva Ecotech Pvt. Ltd. — Solar EPC, BESS, Open Access & Rooftop Power Plants')
@section('description', 'Niva Ecotech: Utility-scale solar parks, rooftop solar EPC, open access solar and battery energy storage systems. 9+ years, 200+ MW delivered across India.')

@section('content')
<!-- HERO -->
<section class="hero" id="home">
  <div class="panel-grid"></div>
  <div class="wrap hero-inner">
    <div>
      <p class="eyebrow" style="color:var(--amber-soft);">Solar EPC · Utility Scale · Rooftop · Open Access</p>
      <h1>Engineering Solar. <em>Sustaining Impact.</em></h1>
      <p class="lede">Reliable solutions across utility-scale and rooftop solar systems. Partnering with industries, developers and institutions across India to plan, build and operate solar assets that perform for decades.</p>
      <div class="hero-ctas">
        <x-guest.button :href="route('guest.contact')" variant="primary">Get Started</x-guest.button>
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

<!-- STAT STRIP -->
<div class="stat-strip">
  <div class="wrap">
    <div class="stat-cell"><div class="stat-num">09<sup>+</sup></div><div class="stat-cap">Years Experience</div></div>
    <div class="stat-cell"><div class="stat-num">200<sup>+</sup></div><div class="stat-cap">MW Delivered</div></div>
    <div class="stat-cell"><div class="stat-num">25<sup>+</sup></div><div class="stat-cap">Ground Mounted Clients</div></div>
    <div class="stat-cell"><div class="stat-num">200<sup>+</sup></div><div class="stat-cap">Rooftop Clients</div></div>
    <div class="stat-cell"><div class="stat-num">200<sup>+</sup></div><div class="stat-cap">Satisfied Clients</div></div>
  </div>
</div>

<!-- INFINITE CLIENT LOGOS SCROLLER -->
@php
$scrollerClients = [
    ['file' => 'menon-pistons.jpg', 'name' => 'Menon Pistons'],
    ['file' => 'sanstar.jpg', 'name' => 'Sanstar'],
    ['file' => 'menon-pistons-and-rings.jpg', 'name' => 'Menon Pistons and Rings'],
    ['file' => 'finolex-plasson.jpg', 'name' => 'Finolex Plasson'],
    ['file' => 'precision-camshaft-limited.jpg', 'name' => 'Precision Camshafts Limited'],
    ['file' => 'bajaj-castings.jpg', 'name' => 'Bajaj Castings'],
    ['file' => 'western-coal-india.jpg', 'name' => 'Western Coal India'],
    ['file' => 'mayura-steels-private-limited.jpg', 'name' => 'Mayura Steels'],
    ['file' => 'kasturi-foundry.jpg', 'name' => 'Kasturi Foundry'],
    ['file' => 'adm-joinflex-private-limited.jpg', 'name' => 'ADM Joinflex'],
    ['file' => 'deeksha-exports.jpg', 'name' => 'Deeksha Exports'],
    ['file' => 'castco.jpg', 'name' => 'Castco'],
    ['file' => 'kie-engineering.jpg', 'name' => 'KIE Engineering'],
    ['file' => 'kw-polypack.jpg', 'name' => 'KW Polypack'],
    ['file' => 'litens-automotive.jpg', 'name' => 'Litens Automotive'],
    ['file' => 'jagadeesh-castings.jpg', 'name' => 'Jagadeesh Castings'],
    ['file' => 'ravicam-manufacturing.jpg', 'name' => 'Ravicam Manufacturing'],
    ['file' => 'ravikiran-paper.jpg', 'name' => 'Ravikiran Paper'],
    ['file' => 'samudra-electronics-private-limited.jpg', 'name' => 'Samudra Electronics'],
    ['file' => 'sapre-auto-ancilary.jpg', 'name' => 'Sapre Auto Ancillary'],
    ['file' => 'seinumero-nirman-private-limited.jpg', 'name' => 'Seinumero Nirman'],
    ['file' => 'siddhivinayak-hospital.jpg', 'name' => 'Siddhivinayak Hospital'],
    ['file' => 'sumit-packaging.jpg', 'name' => 'Sumit Packaging'],
    ['file' => 'hotel-ssk-solitaire.jpg', 'name' => 'Hotel SSK Solitaire'],
];
@endphp

<section class="hero-marquee-section" aria-label="Trusted Clients">
  <div class="marquee-header">
    <span class="marquee-title">Trusted by 200+ Leading Industrial Enterprises Across India</span>
  </div>
  <div class="marquee-container">
    <div class="marquee-track">
      <div class="marquee-group">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="lazy">
          </div>
        @endforeach
      </div>
      <div class="marquee-group" aria-hidden="true">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="lazy">
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="light" id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="reveal">
        <p class="eyebrow">Why Choose Niva Ecotech?</p>
        <h2 style="margin-bottom:20px;">Financial gains, convenience &amp; <em>future-proof investments.</em></h2>
        <div class="about-copy">
          <p>At Niva Ecotech, we stand out as your ideal partner in harnessing the power of sustainable energy solutions. With over nine years of experience, 200+ MW delivered, and 25+ Ground Mounted &amp; 200+ Rooftop satisfied clients across India, we build renewable assets designed for superior long-term performance.</p>
          <p>Our expertise, comprehensive services, proven track record, client-centric approach, turnkey convenience, and transparent communication set us apart.</p>
        </div>
        <ul class="about-points">
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Expertise that Matters</strong>
            </div>
            <p class="about-point-desc">Our experienced team brings a wealth of knowledge ensuring success from conception to completion.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Comprehensive Solution</strong>
            </div>
            <p class="about-point-desc">From project planning to maintenance, we offer a full-suite service covering every facet of solar energy.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Proven Track Record</strong>
            </div>
            <p class="about-point-desc">With a portfolio of successful projects, Niva Ecotech has a track record that speaks to our commitment to excellence.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Client-Centric Approach</strong>
            </div>
            <p class="about-point-desc">Your needs are at the heart of everything we do. We tailor our services to meet your unique requirements.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Turnkey Convenience</strong>
            </div>
            <p class="about-point-desc">Leave the complexities to us. Our turnkey solutions free you from technicalities to focus on what you do best.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Transparent Communication</strong>
            </div>
            <p class="about-point-desc">We believe in open and honest communication. Throughout the project, we keep you informed for well-informed decisions.</p>
          </li>
        </ul>
      </div>
      <div class="reveal about-media">
        <div class="about-photo" id="aboutPhotoContainer">
          <img id="aboutParallaxImg" src="{{ asset('images/about-solar-farm.jpg') }}" alt="Aerial drone view of Niva Ecotech utility-scale solar farm" width="800" height="600" loading="lazy">
        </div>
        <div class="about-badge" id="aboutParallaxBadge">
          <div class="num">9+</div>
          <div class="cap">Years in Renewable&nbsp;Energy</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<div class="trust light">
  <div class="wrap">
    <div class="trust-grid">
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z"/></svg>MNRE-aligned EPC practices</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>Grid-tie &amp; DISCOM liaison</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 20V10M12 20V4M20 20v-7"/></svg>200+ MW cumulative capacity</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-9-9"/></svg>End-to-end O&amp;M contracts</div>
    </div>
  </div>
</div>

<!-- CORE SOLUTIONS / WORK PROFILE -->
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
        <a href="{{ route('guest.services.solar-park-development') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 2: Rooftop Solar EPC -->
      <div class="profile-card reveal">
        <span class="idx">02 / Distributed</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
        <h3>Rooftop Solar EPC</h3>
        <p>Design, procurement and construction of rooftop solar installations for commercial, industrial and residential buildings.</p>
        <div class="profile-tags"><span>C&amp;I Rooftops</span><span>Net Metering</span><span>300+ MW</span></div>
        <a href="{{ route('guest.services.rooftop-solar-epc') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 3: Operations & Maintenance -->
      <div class="profile-card reveal">
        <span class="idx">03 / O&amp;M Services</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        <h3>Operations &amp; Maintenance</h3>
        <p>Regular monitoring, preventive care, cleaning and rapid repair of solar installations to optimize longevity and peak output.</p>
        <div class="profile-tags"><span>Preventive Care</span><span>Performance Audit</span><span>Remote SCADA</span></div>
        <a href="{{ route('guest.services.operations-maintenance') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 4: Fund Raising -->
      <div class="profile-card reveal">
        <span class="idx">04 / Financing</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <h3>Fund Raising</h3>
        <p>Specialized corporate financial solutions, debt syndication and equity structuring tailored to propel solar projects toward completion.</p>
        <div class="profile-tags"><span>Project Finance</span><span>Debt Advisory</span><span>ESG Capital</span></div>
        <a href="{{ route('guest.services.fund-raising') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 5: Project Consulting -->
      <div class="profile-card reveal">
        <span class="idx">05 / Advisory</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
        <h3>Project Consulting</h3>
        <p>Expert feasibility assessments, site selection, regulatory compliance, and DISCOM liaison for maximum ROI on solar investments.</p>
        <div class="profile-tags"><span>Feasibility Studies</span><span>DISCOM Liaison</span><span>Risk Mitigation</span></div>
        <a href="{{ route('guest.services.project-consulting') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 6: Open Access & BESS -->
      <div class="profile-card reveal">
        <span class="idx">06 / Clean Grid</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="7" width="16" height="10" rx="1.5"/><path d="M19 10h2v4h-2"/><path d="M8 10l-1.5 3H9L7.5 16"/></svg></div>
        <h3>Open Access &amp; BESS</h3>
        <p>Group-captive solar supply and Battery Energy Storage Systems (BESS) delivering substantial power cost savings for commercial buyers.</p>
        <div class="profile-tags"><span>Group Captive</span><span>BESS Storage</span><span>Peak Shaving</span></div>
        <a href="{{ route('guest.services.solar-park-development') }}" class="profile-link">Learn more &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- METHODOLOGY -->
<section id="methodology" class="dark">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Work Methodology</p>
      <h2>From feasibility to full generation, in six stages.</h2>
      <p>A single accountable team carries every project through the same sequence, whether it's a commercial rooftop or a utility-scale solar park.</p>
    </div>
    <div class="method-list">
      <div class="method-step reveal"><div class="method-num">01</div><h4>Site Assessment</h4><p>Land/roof survey, solar irradiance analysis, shading assessment, and load feasibility study.</p></div>
      <div class="method-step reveal"><div class="method-num">02</div><h4>Design &amp; Approvals</h4><p>System architecture, civil &amp; electrical engineering, DISCOM permits, and regulatory sign-off.</p></div>
      <div class="method-step reveal"><div class="method-num">03</div><h4>Tier-1 Procurement</h4><p>Sourcing tier-1 PV modules, string/central inverters, and BOS components with strict traceability.</p></div>
      <div class="method-step reveal"><div class="method-num">04</div><h4>Turnkey Construction</h4><p>Civil structure mounting, module installation, cabling, transformers, and safety compliance.</p></div>
      <div class="method-step reveal"><div class="method-num">05</div><h4>Grid Synchronisation</h4><p>Testing, commissioning, CEIG approvals, and grid-tie / net-metering synchronisation.</p></div>
      <div class="method-step reveal"><div class="method-num">06</div><h4>O&amp;M &amp; Monitoring</h4><p>Remote performance monitoring, preventive maintenance, cleaning, and generation reporting.</p></div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section id="team" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Leadership Team</p>
      <h2>Guiding Niva Ecotech towards sustainable energy excellence.</h2>
      <p style="color:rgba(10,22,20,0.7);max-width:620px;margin-top:8px;">Guiding Niva Ecotech towards pioneering sustainable energy solutions and ecological revolution.</p>
    </div>

    <!-- Row 1: Principal Leadership (2 cards) -->
    <div class="team-grid">
      <!-- 1: Ajay Mundada -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ajay-mundada.jpeg') }}" alt="Ajay Mundada - Founder & Director" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info">
          <h4>Ajay Mundada</h4>
          <span class="role">Founder &amp; Director</span>
          <p>Steering corporate strategy, utility-scale solar park development, and high-impact clean energy partnerships across India.</p>
        </div>
      </div>

      <!-- 2: Ayush Agarwal -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ayush-agarwal.jpeg') }}" alt="Ayush Agarwal - Director and CEO" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info">
          <h4>Ayush Agarwal</h4>
          <span class="role">Director and CEO</span>
          <p>Overseeing corporate leadership, project engineering, supply chain resilience, and turnkey EPC execution standards.</p>
        </div>
      </div>
    </div>

    <!-- Row 2: Executive Leadership (3 cards: Deepak, Sudhir, Pandit) -->
    <div class="team-subgrid reveal">
      <!-- 1: Deepak Mundada -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/deepak-mundada.jpeg') }}" alt="Deepak Mundada - Director - Asset Management" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Deepak Mundada</h4>
          <span class="role-sm">Director - Asset Management</span>
          <p>Leading solar asset lifecycle operations, plant uptime &amp; yield optimization, preventive maintenance infrastructure, and long-term asset management.</p>
        </div>
      </div>

      <!-- 2: Dr. Sudhir Muthyala -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/dr-sudhir-muthyala.jpeg') }}" alt="Dr. Sudhir Muthyala - VP - Business Development" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Dr. Sudhir Muthyala</h4>
          <span class="role-sm">VP - Business Development</span>
          <p>Driving corporate business expansion, strategic utility &amp; C&amp;I client acquisition, IPP partnerships, and clean energy venture growth across India.</p>
        </div>
      </div>

      <!-- 3: Aniruddha Pandit -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/aniruddha-pandit.jpeg') }}" alt="Aniruddha Pandit - VP Administration" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Aniruddha Pandit</h4>
          <span class="role-sm">VP Administration</span>
          <p>Directing organizational governance, corporate liaisoning, administrative workflows, and strategic operational excellence.</p>
        </div>
      </div>
    </div>

    @php
$teamMembersRow3 = [
    [
        'name' => 'Sashank Laxman Sapre',
        'role' => 'Channel Management Associate',
        'desc' => 'Provides professional advisory support and assists management on assigned organizational matters.',
        'photo' => 'shashank-sapre.jpeg',
    ],
    [
        'name' => 'Sagar Sanjeev Dalvi',
        'role' => 'Manager - HR',
        'desc' => 'Leads HR operations, recruitment, employee engagement, payroll coordination, compliance and workforce development.',
        'photo' => 'sagar-dalvi.jpeg',
    ],
    [
        'name' => 'Santosh Deoraoji Kadu',
        'role' => 'Head - Business Development (Rooftop)',
        'desc' => 'Santosh Deoraoji Kadu is a seasoned solar energy professional with 26+ years of experience in business development, sales, mark...',
        'photo' => 'santosh-kadu.jpeg',
    ],
    [
        'name' => 'Raj Raju Pandit',
        'role' => 'Design & Project Engineer',
        'desc' => 'Raj Pandit is a Design & Project Engineer with 6+ years of experience in the solar industry, handling solar PV design, engineer...',
        'photo' => 'raj-pandit.jpeg',
    ],
    [
        'name' => 'Praphulla Purandar Kamble',
        'role' => 'Project Management Executive',
        'desc' => 'Praphulla Kamble is an experienced solar project and O&M professional with 5+ years of experience in utility-scale solar projec...',
        'photo' => 'praphulla-kamble.jpeg',
    ],
    [
        'name' => 'Ketaki Sahebrao Gudadhe',
        'role' => 'Junior Design Engineer',
        'desc' => 'Ketaki Gudadhe is a Junior Design Engineer with 6 months of experience, supporting solar PV design and engineering activities.',
        'photo' => 'ketaki-gudadhe.jpeg',
    ],
    [
        'name' => 'Mahesh Pralhad Patil',
        'role' => 'Facility Manager - Site Operations',
        'desc' => 'Manages site administration, records, coordination and project documentation support.',
        'photo' => 'mahesh-patil.jpeg',
    ],
    [
        'name' => 'Somnath Panditrao Ghatage',
        'role' => 'Site Admin Head',
        'desc' => 'Leads site administration, documentation, coordination and workforce support across assigned sites.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Aniket Vaman Shinde',
        'role' => 'Cluster Incharge',
        'desc' => 'Oversees assigned site clusters, manpower, technicians, materials, progress, safety and coordination.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Rahul Dattatray Khadatare',
        'role' => 'Site Incharge',
        'desc' => 'Leads site execution, contractor coordination, manpower, materials, quality, safety and progress.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Vivek Dattatraya Yadav',
        'role' => 'O&M Engineer',
        'desc' => 'Handles solar plant O&M, performance monitoring, troubleshooting, maintenance and operational reporting.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ankush Narayan Dethe',
        'role' => 'Site Incharge',
        'desc' => 'Supervises site execution, contractors, manpower, materials, quality, safety and project schedules.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Abdul Samad Yonnus Shaikh',
        'role' => 'Site Incharge',
        'desc' => 'Supervises solar site activities, manpower, contractor coordination, quality, safety and material control.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Sambhaji Shivaji Bodare',
        'role' => 'Junior Site Supervisor',
        'desc' => 'Supports site supervision, installation activities, manpower coordination, safety and daily reporting.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Jayesh Jitendra Rajput',
        'role' => 'Operations Support',
        'desc' => 'Supports assigned Operations and project activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Shubham Dilip Surwase',
        'role' => 'Operations Support',
        'desc' => 'Supports assigned Operations and project activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Dharmendra Bahadur Singh',
        'role' => 'Site Incharge',
        'desc' => 'Supervises site execution, manpower, contractors, quality, safety, materials and documentation.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Tushar Sanjay Howal',
        'role' => 'Operations Support',
        'desc' => 'Supports site administration and project coordination activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ajay Namdev Budhavle',
        'role' => 'Operations Support',
        'desc' => 'Supports site administration and operational coordination activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Gaibee Balu Sutar',
        'role' => 'Sr. Technician',
        'desc' => 'Leads technical installation, electrical works, troubleshooting, maintenance and technician support.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Sandipakumar Irayya Swami',
        'role' => 'Sr. Technician',
        'desc' => 'Handles senior technical installation, electrical works, troubleshooting and maintenance activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Sudhir Balaso Dhage',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, cabling, equipment installation, testing and maintenance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ajit Shrimant Khandekar',
        'role' => 'Technician',
        'desc' => 'Supports module mounting, electrical works, equipment handling, testing and maintenance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Amar Balbhim Metkari',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, electrical works, material handling and safe site execution.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Digambar Mayapa Yedave',
        'role' => 'Technician',
        'desc' => 'Supports module and electrical installation, maintenance, testing and material handling.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Shrikant Jayant Gove',
        'role' => 'Sr. Technician',
        'desc' => 'Handles senior technical activities, installation support, troubleshooting and maintenance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ankush Namdev Dodake',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, cabling, equipment installation, maintenance and safety.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Mahesh Mohan Hembade',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, electrical works, maintenance and site execution.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Akshay Balaso Kamble',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, cabling, equipment handling, maintenance and safety compliance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Akshay Murlidhar Ghule',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, electrical works, maintenance and testing activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Abhishek Suresh Mane',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, cable works, equipment handling and maintenance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Tushar Tanaji Mali',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, electrical works, material handling and site activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Vijay Vikas Lokhande',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, cabling, maintenance and testing activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Kundlik Uttam Solanakar',
        'role' => 'Technician',
        'desc' => 'Supports solar installation, electrical works, maintenance and safe site execution.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Vikram Vijaykumar Chavan',
        'role' => 'Electrical Engineer',
        'desc' => 'Supports electrical engineering, installation, testing, commissioning and technical troubleshooting.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ganesh Rajendr Dodkule',
        'role' => 'Electrical Engineer',
        'desc' => 'Supports electrical installation, testing, commissioning, troubleshooting and project documentation.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Ravikiran Dnyaneshwar Nagane',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, electrical works, maintenance and site execution.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Dinesh Dattatray Jadhav',
        'role' => 'Technician',
        'desc' => 'Supports solar plant O&M, maintenance, inspections and basic troubleshooting.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Prashant Limbaji Dudhal',
        'role' => 'Technician',
        'desc' => 'Supports preventive maintenance, fault identification, cleaning and solar plant O&M.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Shivraj Gundappa Bandgar',
        'role' => 'Technician',
        'desc' => 'Supports O&M activities, inspections, maintenance and basic fault identification.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Om Vijay Kokare',
        'role' => 'Technician',
        'desc' => 'Supports solar site installation, electrical works, maintenance and safe execution.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Sudhir Dada Shinde',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, cabling, equipment handling and maintenance.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Suraj Sampatrav Gurav',
        'role' => 'Technician',
        'desc' => 'Supports solar PV installation, electrical works, maintenance and site safety.',
        'photo' => 'placeholder-avatar.svg',
    ],
    [
        'name' => 'Laljee Singh Yadav',
        'role' => 'Site Technician',
        'desc' => 'Supports site-level solar installation, structures, cabling, maintenance and technical activities.',
        'photo' => 'placeholder-avatar.svg',
    ],
];
@endphp

    <!-- Row 3: Operational & Engineering Team (All team members from presentation, 6 columns per row) -->
    <div class="team-microgrid reveal">
      @foreach($teamMembersRow3 as $member)
        <div class="team-card-micro">
          <div class="team-photo-wrap-micro">
            <img src="{{ asset('images/team/' . $member['photo']) }}" alt="{{ $member['name'] }} - {{ $member['role'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
          </div>
          <div class="team-info-micro">
            <h4>{{ $member['name'] }}</h4>
            <span class="role-micro">{{ $member['role'] }}</span>
            <p>{{ $member['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ESTEEMED CLIENTS & TESTIMONIALS -->
@php
$testimonialsRow1 = [
    [
        'quote' => 'Niva Ecotech executed our multi-megawatt captive solar park ahead of schedule with flawless grid synchronization. Their engineering rigor reduced our overall energy tariffs by over 40%.',
        'author' => 'Rajendra Menon',
        'role' => 'Managing Director',
        'company' => 'Menon Pistons Ltd.',
        'initials' => 'RM',
        'logo' => 'menon-pistons.jpg',
        'tag' => '4.8 MW Captive Park',
        'metric' => '42% Tariff Cut',
    ],
    [
        'quote' => 'Transitioning our continuous processing facilities to clean solar power was seamless. Niva’s end-to-end liaisoning with MSEDCL and high-efficiency module engineering exceeded all yield targets.',
        'author' => 'Suresh Sancheti',
        'role' => 'VP - Operations & Infra',
        'company' => 'Sanstar Ltd.',
        'initials' => 'SS',
        'logo' => 'sanstar.jpg',
        'tag' => 'Open Access Solar',
        'metric' => '6.2 GWh Annual Yield',
    ],
    [
        'quote' => 'Their turnkey EPC expertise for heavy industrial rooftop solar is unmatched. The customized mounting structures and BESS integration delivered rock-solid stability for our manufacturing lines.',
        'author' => 'Vikas Patil',
        'role' => 'Head of Plant Engineering',
        'company' => 'Precision Camshafts Limited',
        'initials' => 'VP',
        'logo' => 'precision-camshaft-limited.jpg',
        'tag' => 'Rooftop EPC + BESS',
        'metric' => 'Zero Grid Downtime',
    ],
    [
        'quote' => 'The technical precision and safety standards exhibited during our 3.2 MW open-access project set a benchmark. They are our trusted long-term partner for all clean energy expansion across India.',
        'author' => 'Pravin Kulkarni',
        'role' => 'GM - Technical & Projects',
        'company' => 'Finolex Plasson Industries',
        'initials' => 'PK',
        'logo' => 'finolex-plasson.jpg',
        'tag' => '3.2 MW Open Access',
        'metric' => 'Fast-Track Clearance',
    ],
    [
        'quote' => 'For heavy casting furnaces, uninterrupted power quality is vital. Niva delivered a high-yielding solar installation with exceptional SCADA analytics and prompt, round-the-clock O&M support.',
        'author' => 'Mahesh Bajaj',
        'role' => 'Executive Director',
        'company' => 'Bajaj Castings',
        'initials' => 'MB',
        'logo' => 'bajaj-castings.jpg',
        'tag' => 'Industrial Solar EPC',
        'metric' => '99.4% Plant Uptime',
    ],
    [
        'quote' => 'High performance ratio, durable corrosion-resistant structures, and 24/7 remote monitoring. Niva Ecotech provides the peace of mind and financial savings every industrial plant needs.',
        'author' => 'Ashok More',
        'role' => 'Plant Operations Head',
        'company' => 'ADM Joinflex Pvt. Ltd.',
        'initials' => 'AM',
        'logo' => 'adm-joinflex-private-limited.jpg',
        'tag' => '1.5 MW Industrial Rooftop',
        'metric' => '32% OPEX Reduction',
    ],
];

$testimonialsRow2 = [
    [
        'quote' => 'Executing large-scale utility solar in rugged terrain requires profound engineering. Niva Ecotech handled earthworks, HT switchyards, and statutory clearances with absolute mastery.',
        'author' => 'R. K. Shrivastava',
        'role' => 'Chief Project Manager',
        'company' => 'Western Coal India',
        'initials' => 'RS',
        'logo' => 'western-coal-india.jpg',
        'tag' => 'Ground Mount Utility',
        'metric' => '10 MW Landmark Park',
    ],
    [
        'quote' => 'From land topography assessment and HT line approvals to Tier-1 inverter commissioning, Niva’s team proved to be true renewable energy leaders. Our power costs dropped drastically within 90 days.',
        'author' => 'Anand Kasturi',
        'role' => 'Chief Executive Officer',
        'company' => 'Kasturi Foundry',
        'initials' => 'AK',
        'logo' => 'kasturi-foundry.jpg',
        'tag' => 'Heavy Foundry Solar',
        'metric' => '38% Power Cost Cut',
    ],
    [
        'quote' => 'Niva Ecotech’s proactive regulatory approvals and robust string inverter configuration gave us immediate financial ROI and full carbon footprint reduction across our steel plants.',
        'author' => 'Rameshwar Mayura',
        'role' => 'Director - Manufacturing',
        'company' => 'Mayura Steels Pvt. Ltd.',
        'initials' => 'RM',
        'logo' => 'mayura-steels-private-limited.jpg',
        'tag' => '2.5 MW Ground Mount',
        'metric' => '100% Green Compliance',
    ],
    [
        'quote' => 'Outstanding engineering and project handover. Niva’s team managed every single clearance with DISCOM seamlessly and delivered peak generation figures right from month one.',
        'author' => 'Prakash Joshi',
        'role' => 'VP - Infrastructure',
        'company' => 'Finolex Plasson Industries',
        'initials' => 'PJ',
        'logo' => 'finolex-plasson.jpg',
        'tag' => 'Industrial Rooftop EPC',
        'metric' => '35% Carbon Offset',
    ],
    [
        'quote' => 'Healthcare requires zero power interruptions. Niva Ecotech engineered a bespoke rooftop solar system with smart hybrid storage that powers our critical care facilities sustainably.',
        'author' => 'Dr. Sanjay Deshmukh',
        'role' => 'Medical Director',
        'company' => 'Siddhivinayak Hospital',
        'initials' => 'SD',
        'logo' => 'siddhivinayak-hospital.jpg',
        'tag' => 'Healthcare Solar + Hybrid',
        'metric' => '24/7 Clean Power',
    ],
    [
        'quote' => 'Our global buyers demand 100% renewable supply chains. Niva Ecotech’s solar solutions enabled us to achieve our sustainability goals while drastically lowering operating costs.',
        'author' => 'Girish Kulkarni',
        'role' => 'Head of Sustainability & VP',
        'company' => 'Deeksha Exports',
        'initials' => 'GK',
        'logo' => 'deeksha-exports.jpg',
        'tag' => 'Export Textile Unit EPC',
        'metric' => 'RE100 Milestone',
    ],
];
@endphp

<section id="clients" class="light testimonials-section" style="background:var(--paper-2);">
  <div class="wrap">
    <div class="section-head reveal" style="text-align: center; max-width: 780px; margin: 0 auto 44px;">
      <p class="eyebrow" style="justify-content: center;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        Esteemed Clients &amp; Testimonials
      </p>
      <h2 style="margin-top: 8px;">Trusted by India's leading industrial enterprises.</h2>
      <p style="margin-top: 12px; font-size: 16px;">Hear how our turnkey solar parks, rooftop EPC, and open access power plants drive substantial tariff savings and clean energy independence.</p>
    </div>
  </div>

  <div class="testimonials-marquee-wrapper">
    <!-- Row 1: Leftward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-left">
        <div class="testimonials-group">
          @foreach($testimonialsRow1 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach($testimonialsRow1 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Row 2: Rightward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-right">
        <div class="testimonials-group">
          @foreach($testimonialsRow2 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach($testimonialsRow2 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PORTFOLIO -->
<section id="portfolio" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Featured Portfolio</p>
      <h2>High-performance solar parks &amp; installations.</h2>
      <p>A glimpse of our landmark commissioned utility-scale and open access solar parks across Maharashtra and India.</p>
    </div>
    <div class="portfolio-grid">
      <!-- Project 1 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-menon-pistons.jpg') }}" alt="Menon Pistons Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/menon-pistons.jpg') }}" alt="Menon Pistons Logo" loading="lazy">
            </div>
            <h4>MENON PISTONS</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Shiroli MIDC
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">4.00 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-sanstar.jpg') }}" alt="Sanstar Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/sanstar.jpg') }}" alt="Sanstar Logo" loading="lazy">
            </div>
            <h4>SANSTAR</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Shirpur
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">3.50 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-menon-pistons-rings.jpg') }}" alt="Menon Pistons & Rings Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/menon-pistons-and-rings.jpg') }}" alt="Menon Pistons and Rings Logo" loading="lazy">
            </div>
            <h4>MENON PISTONS &amp; RINGS</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Toap Sambhapur
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">3.00 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/hero/3_Solarpark.jpg') }}" alt="Castco Solar Park" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/castco.jpg') }}" alt="Castco Logo" loading="lazy">
            </div>
            <h4>CASTCO</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Toap Sambhapur
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">2.80 <small>MWh</small></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Portfolio Navigation CTAs -->
    <div class="reveal" style="margin-top:40px;display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
      <a href="{{ route('guest.portfolio.solar-parks') }}" class="btn btn-primary">View All Solar Parks</a>
      <a href="{{ route('guest.portfolio.rooftop') }}" class="btn btn-ghost" style="color:var(--deep);border-color:var(--line-light);">View Rooftop Portfolio</a>
    </div>
  </div>
</section>

@php
    $homeBlogs = \App\Models\Blog::query()
        ->with('author')
        ->published()
        ->showOnHome()
        ->latest('published_at')
        ->take(3)
        ->get();
@endphp

@if($homeBlogs->isNotEmpty())
<!-- LATEST INSIGHTS & ARTICLES -->
<section id="insights" class="light" style="background:var(--paper-2);padding:80px 0;">
  <div class="wrap">
    <div class="section-head reveal" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:40px;">
      <div>
        <p class="eyebrow">Intelligence &amp; Case Studies</p>
        <h2>Latest Solar Insights.</h2>
        <p>Market trends, engineering perspectives, and regulatory updates from our solar specialists.</p>
      </div>
      <a href="{{ route('guest.blogs.index') }}" class="btn btn-ghost" style="color:var(--deep);border-color:var(--line-light);">
        View All Articles &rarr;
      </a>
    </div>

    <div class="blog-home-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:24px;">
      @foreach($homeBlogs as $hBlog)
        <article class="reveal" style="background:var(--white);border-radius:16px;overflow:hidden;border:1px solid var(--line-light);display:flex;flex-direction:column;box-shadow:0 4px 16px -4px rgba(10,22,20,0.06);transition:transform .3s ease, box-shadow .3s ease;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 32px -8px rgba(10,22,20,0.12)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px -4px rgba(10,22,20,0.06)'">
          <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" style="display:block;height:190px;overflow:hidden;position:relative;">
            <img src="{{ $hBlog->featured_image_url }}" alt="{{ $hBlog->title }}" style="width:100%;height:100%;object-fit:cover;transition:transform .5s ease;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" loading="lazy">
            <div style="position:absolute;top:12px;left:12px;background:rgba(14,38,35,0.85);backdrop-filter:blur(4px);color:var(--amber-soft);padding:3px 10px;border-radius:6px;font-size:11px;font-weight:600;">
              {{ $hBlog->category }}
            </div>
          </a>
          <div style="padding:22px;display:flex;flex-direction:column;flex:1;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:12px;font-family:var(--font-mono);color:rgba(10,22,20,0.6);">
              <span>{{ $hBlog->published_at?->format('M d, Y') }}</span>
              <span>{{ $hBlog->reading_time }} min read</span>
            </div>
            <h3 style="font-size:17px;font-weight:700;margin-bottom:10px;line-height:1.35;color:var(--ink);font-family:var(--font-display);">
              <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" style="color:inherit;text-decoration:none;">
                {{ $hBlog->title }}
              </a>
            </h3>
            <p style="font-size:13px;line-height:1.6;color:rgba(10,22,20,0.7);margin-bottom:16px;flex:1;">
              {{ $hBlog->excerpt ?: Str::limit(strip_tags($hBlog->content), 100) }}
            </p>
            <div style="padding-top:12px;border-top:1px solid var(--line-light);display:flex;align-items:center;justify-content:space-between;">
              <span style="font-size:12px;font-weight:600;color:var(--ink);">{{ $hBlog->author?->name ?? 'Niva Team' }}</span>
              <a href="{{ route('guest.blogs.show', $hBlog->slug) }}" style="font-size:12px;font-weight:700;color:var(--copper);text-decoration:none;">
                Read &rarr;
              </a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- CTA BANNER -->
<section class="light" style="padding-top:0;">
  <div class="wrap">
    <div class="cta-banner reveal">
      <div class="cta-banner-content">
        <h3>Let's power a brighter future.</h3>
        <p>Ready to start your renewable energy journey? Talk to our solar engineering experts today.</p>
      </div>
      <div class="cta-banner-actions">
        <span class="cta-phone-label">Call Us Now</span>
        <a href="tel:+919404366896" class="cta-phone-link">+91 9404 366 896</a>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="dark">
  <div class="wrap">
    <div class="contact-grid">
      <div class="reveal">
        <p class="eyebrow">Get In Touch</p>
        <h3>Let's discuss your green future.</h3>
        <p style="color:rgba(247,245,238,0.7);margin-bottom:24px;line-height:1.6;">Whether you're looking for utility-scale solar parks, rooftop EPC, operations &amp; maintenance, or project consulting, our team is here to assist you.</p>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <div>
            <strong>Headquarter:</strong><br>
            2nd Floor, Monte Rosa, 205 A &amp; B, Sinhgad Rd, Hingne Khurd, Pune, Maharashtra 411051
          </div>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
          <a href="tel:+919404366896">+91 9404 366 896</a>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          <a href="mailto:info@nivaecotech.com">info@nivaecotech.com</a>
        </div>
        <div class="social-row">
          <a href="https://www.facebook.com/nivaecotech" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M14 9h3V6h-3a3 3 0 00-3 3v2H9v3h2v6h3v-6h3l1-3h-4V9a1 1 0 011-1z"/></svg></a>
          <a href="https://www.linkedin.com/company/niva-ecotech-pvt-ltd/people/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="9" width="4" height="12"/><circle cx="5" cy="5" r="1.6"/><path d="M11 21v-7a3 3 0 016 0v7M17 21v-7"/></svg></a>
        </div>
      </div>
      <div class="reveal">
        <div class="form-card">
          <div class="form-row">
            <div class="field"><label for="fname">Your Name</label><input id="fname" type="text" placeholder="Full name"></div>
            <div class="field"><label for="femail">Your Email</label><input id="femail" type="email" placeholder="you@company.com"></div>
          </div>
          <div class="form-row">
            <div class="field"><label for="fservice">Select a Service</label>
              <select id="fservice">
                <option>Solar Park Development</option>
                <option>Rooftop Solar EPC</option>
                <option>Operations &amp; Maintenance</option>
                <option>Fund Raising</option>
                <option>Project Consulting</option>
              </select>
            </div>
            <div class="field"><label for="fphone">Contact Number</label><input id="fphone" type="tel" placeholder="+91 9404 366 896"></div>
          </div>
          <div class="field" style="margin-bottom:16px;">
            <label for="fmsg">Special Request / Message</label>
            <textarea id="fmsg" placeholder="Tell us about your project requirements and site details"></textarea>
          </div>
          <x-guest.button type="button" variant="primary" onclick="alert('Thank you for contacting Niva Ecotech! We will reach out shortly.')" style="width:100%; justify-content:center;">Request a Callback</x-guest.button>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
